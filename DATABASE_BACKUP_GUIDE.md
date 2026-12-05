# Database Backup Guide
## MySQL 8 Backup & Restore for Laravel E-Commerce

---

## 1. Backup Strategy

| Parameter | Value |
|-----------|-------|
| **Frequency** | Daily (03:00 AM) |
| **Retention** | 30 days local, 90 days off-site |
| **Type** | Logical (mysqldump) + Physical (optional) |
| **Compression** | gzip |
| **Verification** | Checksum + test restore monthly |
| **Off-site** | S3 / Cloudflare R2 / Wasabi |

---

## 2. Daily Backup Script

### `/usr/local/bin/backup-clothing-store.sh`
```bash
#!/usr/bin/env bash
# Daily MySQL backup for clothing-store
# Run via cron: 0 3 * * * /usr/local/bin/backup-clothing-store.sh

set -euo pipefail

# ========== CONFIGURATION ==========
DB_NAME="clothing_store"
DB_USER="clothing_store_user"
DB_PASS="${MYSQL_BACKUP_PASSWORD:-}"  # Set via environment or .my.cnf
DB_HOST="127.0.0.1"
DB_PORT="3306"

BACKUP_DIR="/var/backups/clothing-store"
DATE=$(date +"%Y%m%d_%H%M%S")
RETENTION_DAYS=30

# S3/R2 Off-site (optional - uncomment and configure)
# S3_BUCKET="your-bucket"
# S3_PREFIX="backups/clothing-store"
# AWS_PROFILE="backup"

# ========== PREPARATION ==========
mkdir -p "${BACKUP_DIR}"
LOG_FILE="/var/log/backup-clothing-store.log"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*" | tee -a "${LOG_FILE}"
}

error() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] ERROR: $*" | tee -a "${LOG_FILE}" >&2
}

# ========== BACKUP ==========
FILENAME="clothing-store_${DATE}.sql.gz"
FILEPATH="${BACKUP_DIR}/${FILENAME}"

log "Starting backup: ${FILENAME}"

# Dump with optimal settings for InnoDB
mysqldump \
    --host="${DB_HOST}" \
    --port="${DB_PORT}" \
    --user="${DB_USER}" \
    --password="${DB_PASS}" \
    --single-transaction \
    --routines \
    --triggers \
    --events \
    --set-gtid-purged=OFF \
    --quick \
    --lock-tables=false \
    --default-character-set=utf8mb4 \
    "${DB_NAME}" | gzip -c > "${FILEPATH}"

# Verify
if [[ ! -f "${FILEPATH}" ]]; then
    error "Backup file not created: ${FILEPATH}"
    exit 1
fi

SIZE=$(du -h "${FILEPATH}" | cut -f1)
log "Backup created: ${FILEPATH} (${SIZE})"

# Quick integrity check
if ! gzip -t "${FILEPATH}"; then
    error "Backup file corrupted: ${FILEPATH}"
    rm -f "${FILEPATH}"
    exit 1
fi

# Checksum
SHA256=$(sha256sum "${FILEPATH}" | cut -d' ' -f1)
log "SHA256: ${SHA256}"
echo "${SHA256}  ${FILENAME}" >> "${BACKUP_DIR}/checksums.sha256"

# ========== OFF-SITE COPY (Optional) ==========
# Uncomment and configure for S3/R2/Wasabi
# if command -v aws &> /dev/null && [[ -n "${S3_BUCKET}" ]]; then
#     log "Uploading to S3..."
#     aws s3 cp "${FILEPATH}" "s3://${S3_BUCKET}/${S3_PREFIX}/${FILENAME}" \
#         --storage-class STANDARD_IA \
#         --metadata sha256="${SHA256},db=${DB_NAME},date=${DATE}" \
#         --profile "${AWS_PROFILE}" \
#         >> "${LOG_FILE}" 2>&1
#     
#     if [[ $? -eq 0 ]]; then
#         log "S3 upload successful"
#     else
#         error "S3 upload failed"
#     fi
# fi

# ========== RETENTION ==========
log "Cleaning up backups older than ${RETENTION_DAYS} days..."
find "${BACKUP_DIR}" -maxdepth 1 -name "clothing-store_*.sql.gz" -mtime +${RETENTION_DAYS} -delete

# Cleanup checksums
find "${BACKUP_DIR}" -maxdepth 1 -name "checksums.sha256" -exec sed -i "/$(date -d \"-${RETENTION_DAYS} days\" +%Y%m%d)/d" {} \;

log "Backup completed successfully"
```

```bash
chmod +x /usr/local/bin/backup-clothing-store.sh
```

### Cron Entry
```bash
# As root
crontab -e
# Add:
0 3 * * * MYSQL_BACKUP_PASSWORD='your_password' /usr/local/bin/backup-clothing-store.sh >> /var/log/backup-clothing-store.log 2>&1
```

### Secure Password Storage
```bash
# Option 1: .my.cnf (recommended)
cat > /root/.my.cnf << 'EOF'
[client]
user=clothing_store_user
password=YOUR_DB_PASSWORD
EOF
chmod 600 /root/.my.cnf

# Then remove -p from mysqldump and use --defaults-extra-file=/root/.my.cnf
```

---

## 2. Restore Procedure

### `/usr/local/bin/restore-clothing-store.sh`
```bash
#!/usr/bin/env bash
# Restore clothing-store database from backup
# Usage: ./restore-clothing-store.sh [backup_file]

set -euo pipefail

BACKUP_FILE="${1:-}"
BACKUP_DIR="/var/backups/clothing-store"

if [[ -z "${BACKUP_FILE}" ]]; then
    echo "Available backups:"
    ls -1t "${BACKUP_DIR}"/clothing-store_*.sql.gz | head -10
    echo ""
    read -rp "Enter backup filename (or 'latest'): " BACKUP_FILE
fi

if [[ "${BACKUP_FILE}" == "latest" ]]; then
    BACKUP_FILE=$(ls -1t "${BACKUP_DIR}"/clothing-store_*.sql.gz | head -1)
else
    BACKUP_FILE="${BACKUP_DIR}/${BACKUP_FILE}"
fi

if [[ ! -f "${BACKUP_FILE}" ]]; then
    echo "ERROR: Backup file not found: ${BACKUP_FILE}" >&2
    exit 1
fi

echo "Restore from: ${BACKUP_FILE}"
read -rp "This will REPLACE the current database. Continue? (yes/no): " CONFIRM
if [[ "${CONFIRM}" != "yes" ]]; then
    echo "Aborted."
    exit 1
fi

# ========== PRE-RESTORE ==========
APP_DIR="/var/www/clothing-store/current"

log() { echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*"; }

log "Stopping queue worker..."
systemctl stop laravel-queue-worker

log "Putting application in maintenance mode..."
cd "${APP_DIR}"
php artisan down --message="Database restore in progress" --retry=60

# ========== RESTORE ==========
log "Restoring database from ${BACKUP_FILE}..."
gunzip -c "${BACKUP_FILE}" | mysql -u clothing_store_user -p clothing_store

if [[ $? -ne 0 ]]; then
    echo "ERROR: Restore failed!" >&2
    # Try to bring app back up
    cd "${APP_DIR}" && php artisan up
    systemctl start laravel-queue-worker
    exit 1
fi

log "Database restored successfully"

# ========== POST-RESTORE ==========
log "Running migrations (if any)..."
cd "${APP_DIR}"
php artisan migrate --force --no-interaction

log "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:cache-components

log "Restarting queue worker..."
systemctl start laravel-queue-worker

log "Bringing application online..."
php artisan up

log "Running health check..."
sleep 3
if curl -sf http://localhost/up >/dev/null; then
    log "RESTORE COMPLETE - Application healthy"
else
    error "Health check failed after restore!"
    exit 1
fi
```

```bash
chmod +x /usr/local/bin/restore-clothing-store.sh
```

---

## 3. Backup Verification

### Monthly Integrity Check
```bash
#!/usr/bin/env bash
# /usr/local/bin/verify-backups.sh
# Run monthly via cron

BACKUP_DIR="/var/backups/clothing-store"
LOG="/var/log/backup-verification.log"

echo "[$(date)] Starting backup verification" >> "${LOG}"

# Check last 7 backups
for file in $(ls -1t "${BACKUP_DIR}"/clothing-store_*.sql.gz | head -7); do
    if gzip -t "${file}"; then
        echo "[$(date)] OK: ${file}" >> "${LOG}"
    else
        echo "[$(date)] CORRUPT: ${file}" >> "${LOG}"
        # Alert!
    fi
done

# Check checksums
if [[ -f "${BACKUP_DIR}/checksums.sha256" ]]; then
    cd "${BACKUP_DIR}"
    sha256sum -c checksums.sha256 >> "${LOG}" 2>&1
fi

echo "[$(date)] Verification complete" >> "${LOG}"
```

---

## 4. Off-Site Storage (S3 / Cloudflare R2 / Wasabi)

### AWS CLI Setup
```bash
apt install -y awscli
aws configure
# AWS Access Key ID: XXX
# AWS Secret Access Key: XXX
# Default region: auto (R2) or ap-southeast-1
# Output format: json
```

### R2 Bucket Policy (Cloudflare)
```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Sid": "AllowBackupUser",
      "Effect": "Allow",
      "Principal": {"AWS": "arn:aws:iam::ACCOUNT:user/backup-user"},
      "Action": ["s3:PutObject", "s3:GetObject", "s3:ListBucket"],
      "Resource": [
        "arn:aws:s3:::your-bucket",
        "arn:aws:s3:::your-bucket/backups/clothing-store/*"
      ]
    }
  ]
}
```

### Lifecycle Rule (R2/S3)
```json
{
  "Rules": [
    {
      "ID": "BackupRetention",
      "Status": "Enabled",
      "Filter": {"Prefix": "backups/clothing-store/"},
      "Expiration": {"Days": 90},
      "NoncurrentVersionExpiration": {"NoncurrentDays": 30}
    }
  ]
}
```

---

## 5. Disaster Recovery Scenarios

| Scenario | RTO | RPO | Action |
|----------|-----|-----|--------|
| Single table corruption | 15 min | 24h | Restore table from dump |
| Full DB loss | 30 min | 24h | Full restore from latest backup |
| VPS failure | 2 hours | 24h | Provision new VPS, restore DB, deploy app |
| Region outage | 4 hours | 24h | Failover to backup region (if configured) |

---

## 6. Testing Schedule

| Test | Frequency | Owner |
|------|-----------|-------|
| Daily backup success | Daily (automated) | System |
| Backup integrity (gzip -t) | Daily (automated) | System |
| Full restore to staging | Monthly | DevOps |
| Data integrity check | Monthly | DBA |
| Failover drill | Quarterly | Team |

---

## 7. Emergency Contacts

| Role | Name | Phone | Email |
|------|------|-------|-------|
| Primary DBA | | | |
| DevOps Lead | | | |
| Cloud Provider Support | | | |
| Application Owner | | | |

---

*Document Version: 1.0*  
*Last Updated: 2026-12-05*