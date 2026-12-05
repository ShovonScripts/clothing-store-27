# Production Deployment Guide
## Laravel 12 Men's Fashion E-Commerce Platform

**Target:** Single VPS (Singapore) + Cloudflare  
**Stack:** PHP 8.3, Laravel 12, MySQL 8, Nginx, PHP-FPM  
**Payment Methods:** COD + Manual bKash Send Money only

---

## 1. Server Requirements

### Minimum VPS Specs
| Resource | Minimum | Recommended |
|----------|---------|-------------|
| CPU | 2 vCPU | 4 vCPU |
| RAM | 2 GB | 4 GB |
| Disk | 20 GB SSD | 50 GB SSD |
| OS | Ubuntu 22.04 LTS / 24.04 LTS | Ubuntu 24.04 LTS |

### Required Software
```bash
# PHP 8.3 with required extensions
sudo apt update && sudo apt install -y \
    php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-zip php8.3-gd \
    php8.3-bcmath php8.3-intl php8.3-cli php8.3-common \
    php8.3-readline php8.3-soap

# MySQL 8
sudo apt install -y mysql-server

# Nginx
sudo apt install -y nginx

# Node.js 20+ (for Vite build)
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Certbot (Let's Encrypt)
sudo apt install -y certbot python3-certbot-nginx
```

### PHP Extensions Verification
```bash
php -m | grep -E 'bcmath|ctype|curl|dom|fileinfo|filter|gd|hash|iconv|intl|mbstring|mysqlnd|openssl|pdo|pdo_mysql|session|tokenizer|xml|zip|zlib'
```

---

## 2. Environment Configuration

### Production .env Template
Create `/var/www/clothing-store/shared/.env` with:

```bash
APP_NAME="R & M Fashion House"
APP_ENV=production
APP_KEY=base64:GENERATED_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

APP_LOCALE=bn
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=bn_BD
APP_TIMEZONE=Asia/Dhaka

APP_MAINTENANCE_DRIVER=file

PHP_CLI_SERVER_WORKERS=4
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clothing_store
DB_USERNAME=clothing_store_user
DB_PASSWORD=STRONG_RANDOM_PASSWORD

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=postmaster@yourdomain.com
MAIL_PASSWORD=MAILGUN_API_KEY
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"

ADMIN_EMAIL=admin@yourdomain.com
ADMIN_PASSWORD=STRONG_ADMIN_PASSWORD
ADMIN_NAME="Store Admin"

STORE_NAME="R & M Fashion House"
STORE_DESCRIPTION="Men's fashion store for Bangladesh"
STORE_PHONE="01XXXXXXXXX"
WHATSAPP_NUMBER="8801XXXXXXXXX"
FACEBOOK_URL=https://facebook.com/yourpage
INSTAGRAM_URL=https://instagram.com/yourpage
TIKTOK_URL=
MESSENGER_URL=
STORE_ADDRESS="Your store address here"

BKASH_NUMBER=01XXXXXXXXX
BKASH_VERIFY_HOURS=24
COD_ENABLED=true
BKASH_ENABLED=true

DELIVERY_INSIDE_DHAKA=70
DELIVERY_OUTSIDE_DHAKA=130
FREE_DELIVERY_OVER=0

MAX_PENDING_ORDERS_PER_PHONE_PER_DAY=3
MIN_ORDER_AMOUNT=0

META_PIXEL_ID=YOUR_PIXEL_ID
META_CAPI_TOKEN=YOUR_CAPI_TOKEN

INVOICE_FOOTER_NOTE="Thank you for shopping with us!"
```

### Generate APP_KEY
```bash
cd /var/www/clothing-store/current
php artisan key:generate --force
```

---

## 3. Database Setup

### Create Database & User
```sql
CREATE DATABASE clothing_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'clothing_store_user'@'localhost' IDENTIFIED BY 'STRONG_RANDOM_PASSWORD';
GRANT ALL PRIVILEGES ON clothing_store.* TO 'clothing_store_user'@'localhost';
FLUSH PRIVILEGES;
```

### Run Migrations
```bash
cd /var/www/clothing-store/current
php artisan migrate --force --no-interaction
```

---

## 4. Nginx Configuration

### `/etc/nginx/sites-available/clothing-store`
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;

    root /var/www/clothing-store/current/public;
    index index.php index.html;

    # SSL - Cloudflare Origin CA or Let's Encrypt
    ssl_certificate /etc/ssl/certs/clothing-store.pem;
    ssl_certificate_key /etc/ssl/private/clothing-store.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers (also in Laravel middleware)
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header Referrer-Policy strict-origin-when-cross-origin;
    add_header Permissions-Policy "camera=(), microphone=(), geolocation=()";

    # Gzip
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml application/json application/javascript application/xml+rss application/atom+xml image/svg+xml;

    # Static asset caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    # Favicon
    location = /favicon.ico { access_log off; log_not_found off; }

    # Robots.txt
    location = /robots.txt { access_log off; log_not_found off; }

    # Sitemap
    location = /sitemap.xml { access_log off; log_not_found off; }

    # PHP handling
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
        fastcgi_read_timeout 60s;
    }

    # Deny hidden files
    location ~ /\.(?!well-known) {
        deny all;
    }

    # Block sensitive files
    location ~ /\.(env|git|htaccess|htpasswd) {
        deny all;
    }
}
```

### Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/clothing-store /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 5. PHP-FPM Configuration

### `/etc/php/8.3/fpm/pool.d/www.conf` adjustments
```ini
[www]
user = www-data
group = www-data
listen = /run/php/php8.3-fpm.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 15
pm.max_requests = 500

request_terminate_timeout = 60s
request_slowlog_timeout = 10s
slowlog = /var/log/php8.3-fpm-slow.log

php_admin_value[error_log] = /var/log/php8.3-fpm-error.log
php_admin_flag[log_errors] = on
php_value[session.save_handler] = files
php_value[session.save_path] = /var/lib/php/sessions
```

```bash
sudo systemctl restart php8.3-fpm
```

---

## 6. SSL/TLS with Cloudflare

### Cloudflare SSL Mode: **Full (Strict)**

1. Generate Cloudflare Origin CA Certificate:
   - Cloudflare Dashboard → SSL/TLS → Origin Server → Create Certificate
   - Save as `/etc/ssl/certs/clothing-store.pem` and `/etc/ssl/private/clothing-store.key`

2. Or use Let's Encrypt (if not using Cloudflare proxy):
   ```bash
   sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
   ```

3. Verify:
   ```bash
   curl -I https://yourdomain.com
   # Should show: Strict-Transport-Security, CF-Ray header
   ```

---

## 7. Trusted Proxies Configuration

Create `app/Http/Middleware/TrustProxies.php`:
```php
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    protected array $proxies = '*';

    protected array $headers = Request::HEADER_X_FORWARDED_FOR |
                               Request::HEADER_X_FORWARDED_HOST |
                               Request::HEADER_X_FORWARDED_PORT |
                               Request::HEADER_X_FORWARDED_PROTO |
                               Request::HEADER_X_FORWARDED_AWS_ELB;
}
```

Register in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->trustProxies(at: '*');
    // ... existing middleware
})
```

---

## 7. Queue Worker (systemd)

### `/etc/systemd/system/laravel-queue-worker.service`
```ini
[Unit]
Description=Laravel Queue Worker
After=network.target mysql.service

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=/var/www/clothing-store/current
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600 --timeout=60 --memory=256
Restart=always
RestartSec=5
StandardOutput=append:/var/log/laravel-queue-worker.log
StandardError=append:/var/log/laravel-queue-worker-error.log

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now laravel-queue-worker
sudo systemctl status laravel-queue-worker
```

---

## 8. Laravel Scheduler (cron)

```bash
# Edit crontab for www-data
sudo crontab -u www-data -e
```

Add:
```bash
* * * * * cd /var/www/clothing-store/current && php artisan schedule:run >> /dev/null 2>&1
```

### Scheduled Commands (from `app/Console/Kernel.php`)
- `ExpireUnverifiedBkashPayments` — daily, expires unverified bKash orders > 24h

---

## 8. Database Backup

### Backup Script: `/usr/local/bin/backup-clothing-store.sh`
```bash
#!/bin/bash
set -euo pipefail

DB_NAME="clothing_store"
DB_USER="clothing_store_user"
DB_PASS="YOUR_DB_PASSWORD"
BACKUP_DIR="/var/backups/clothing-store"
DATE=$(date +"%Y%m%d_%H%M%S")
RETENTION_DAYS=30

mkdir -p "$BACKUP_DIR"

# Dump
mysqldump -u"$DB_USER" -p"$DB_PASS" --single-transaction --routines --triggers "$DB_NAME" | \
    gzip > "$BACKUP_DIR/clothing-store_$DATE.sql.gz"

# Verify
if [ -f "$BACKUP_DIR/clothing-store_$DATE.sql.gz" ]; then
    echo "Backup created: $BACKUP_DIR/clothing-store_$DATE.sql.gz"
    
    # Upload to S3/R2 (optional)
    # aws s3 cp "$BACKUP_DIR/clothing-store_$DATE.sql.gz" s3://your-bucket/backups/
    
    # Cleanup old backups
    find "$BACKUP_DIR" -name "clothing-store_*.sql.gz" -mtime +30 -delete
else
    echo "Backup failed!" >&2
    exit 1
fi
```

```bash
chmod +x /usr/local/bin/backup-clothing-store.sh
```

### Cron for Daily Backup
```bash
# Run at 3:00 AM daily
0 3 * * * /usr/local/bin/backup-clothing-store.sh >> /var/log/backup-clothing-store.log 2>&1
```

### Restore Procedure
```bash
# 1. Stop queue workers
sudo systemctl stop laravel-queue-worker

# 2. Put in maintenance mode
cd /var/www/clothing-store/current
php artisan down --message="Maintenance in progress" --retry=60

# 3. Restore
gunzip -c /var/backups/clothing-store/clothing-store_20240101_030000.sql.gz | \
    mysql -u clothing_store_user -p clothing_store

# 4. Run migrations (if schema changed)
php artisan migrate --force

# 5. Clear caches
php artisan config:clear
php artisan cache:clear

# 6. Restart queue
sudo systemctl restart laravel-queue-worker

# 6. Bring back online
php artisan up
```

### Monthly Restore Test
Schedule monthly: Restore to staging server, run `php artisan test`, verify data integrity.

---

## 9. Logging & Monitoring

### Laravel Log Rotation
```bash
# /etc/logrotate.d/laravel
/var/www/clothing-store/shared/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
    postrotate
        systemctl reload php8.3-fpm > /dev/null 2>&1 || true
    endscript
}
```

### Queue Failure Monitoring
```bash
# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Clear failed jobs older than 7 days
php artisan queue:prune-failed --hours=168
```

### Application Monitoring
- **Sentry**: Add `sentry/sentry-laravel` package, configure DSN
- **Uptime**: UptimeRobot/BetterStack monitoring `/up`, `/shop`, `/checkout`
- **VPS Resources**: Netdata, Prometheus+Grafana, or CloudWatch

---

## 10. Deployment Procedure

### Quick Deploy (from `deploy.sh`)
```bash
# On server
cd /var/www/clothing-store
./deploy.sh production
```

### Manual Step-by-Step
```bash
# 1. Enter maintenance mode (optional, for major releases)
cd /var/www/clothing-store/current
php artisan down --message="Deploying update" --retry=60

# 2. Pull latest code
cd /var/www/clothing-store
git fetch origin
git reset --hard origin/main

# 3. Install dependencies
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# 4. Build assets
npm ci --prefer-offline --no-audit --no-fund
npm run build

# 4. Run migrations
php artisan migrate --force --no-interaction

# 5. Create storage symlink if missing
php artisan storage:link

# 6. Clear and rebuild caches
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:cache-components

# 6. Restart queue workers
php artisan queue:restart

# 7. Reload PHP-FPM
sudo systemctl reload php8.3-fpm

# 8. Health check
curl -sf http://localhost/up

# 9. Disable maintenance mode
php artisan up
```

### Rollback Procedure
```bash
# 1. Stop queue
sudo systemctl stop laravel-queue-worker

# 2. Switch symlink to previous release
cd /var/www/clothing-store/releases
PREVIOUS=$(ls -1t | head -n 2 | tail -n 1)
ln -nfs "/var/www/clothing-store/releases/$PREVIOUS" /var/www/clothing-store/current

# 3. Reload PHP-FPM
sudo systemctl reload php8.3-fpm

# 3. Restart queue
sudo systemctl start laravel-queue-worker

# 4. Health check
curl -sf http://localhost/up
```

---

## 10. Production Smoke Test Checklist

Run after deployment with test data (no real payments):

| # | Test | Expected |
|---|------|----------|
| 1 | Homepage loads | 200, brand visible |
| 2 | Shop page loads | 200, products shown |
| 3 | Product detail page | 200, variants selectable |
| 4 | Cart add/remove | Quantity updates |
| 5 | COD checkout flow | Order created, status=Pending |
| 6 | bKash checkout flow | Order created, status=Awaiting Verification |
| 7 | Admin login | 200, dashboard accessible |
| 8 | Order approval (COD) | Status → Confirmed |
| 9 | bKash verification | Status → Paid → Confirmed |
| 10 | Shipping action | Status → Shipped |
| 11 | Delivery marking | Status → Delivered |
| 12 | COD collection | Payment → Paid |
| 13 | Order tracking | 200 with correct status |
| 14 | Sitemap.xml | Valid XML, products listed |
| 15 | robots.txt | Valid, sitemap line present |
| 16 | Health endpoint | `/up` returns 200 |
| 17 | HTTPS redirect | HTTP → 301 HTTPS |
| 18 | CSP headers | Present in response |
| 19 | Mobile viewport | 360px responsive |
| 20 | Queue worker running | `systemctl status` = active |

**Do not process real payments during smoke test.**

---

## 11. Rollback Quick Reference

```bash
# If deployment fails health check:
cd /var/www/clothing-store/releases
PREV=$(ls -1t | head -n 2 | tail -n 1)
ln -nfs "/var/www/clothing-store/releases/$PREV" /var/www/clothing-store/current
sudo systemctl reload php8.3-fpm
cd /var/www/clothing-store/current && php artisan queue:restart
curl -sf http://localhost/up
```

---

## 12. Key Paths Reference

| Item | Path |
|------|------|
| App Root | `/var/www/clothing-store/current` |
| Shared Storage | `/var/www/clothing-store/shared/storage` |
| Shared .env | `/var/www/clothing-store/shared/.env` |
| Releases | `/var/www/clothing-store/releases/` |
| Nginx Config | `/etc/nginx/sites-available/clothing-store` |
| PHP-FPM Pool | `/etc/php/8.3/fpm/pool.d/www.conf` |
| Queue Worker Service | `/etc/systemd/system/laravel-queue-worker.service` |
| Backups | `/var/backups/clothing-store/` |
| Logs | `/var/www/clothing-store/shared/storage/logs/` |

---

*Document Version: 1.0*  
*Last Updated: 2026-12-05*