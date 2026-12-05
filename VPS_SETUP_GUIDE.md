# VPS Setup Guide
## Single VPS (Singapore) + Cloudflare for Laravel 12 E-Commerce

---

## 1. VPS Provisioning

### Provider Options
- **DigitalOcean**: Singapore-1 (SGP1)
- **Vultr**: Singapore
- **Linode**: Singapore
- **AWS Lightsail**: Singapore
- **Hetzner**: Singapore (limited)

### Recommended Specs
- **CPU**: 4 vCPU
- **RAM**: 4 GB
- **Disk**: 50 GB NVMe SSD
- **OS**: Ubuntu 24.04 LTS (64-bit)
- **Network**: 1 Gbps, IPv4 + IPv6

---

## 2. Initial Server Setup

### 2.1 Create Non-Root User
```bash
ssh root@your-vps-ip

# Create deploy user
adduser deploy --gecos "" --disabled-password
usermod -aG sudo deploy

# Setup SSH key
mkdir -p /home/deploy/.ssh
cp ~/.ssh/authorized_keys /home/deploy/.ssh/
chown -R deploy:deploy /home/deploy/.ssh
chmod 700 /home/deploy/.ssh
chmod 600 /home/deploy/.ssh/authorized_keys

# Disable root SSH login
sed -i 's/^PermitRootLogin yes/PermitRootLogin no/' /etc/ssh/sshd_config
systemctl reload ssh
```

### 2.2 Firewall (UFW)
```bash
ufw default deny incoming
ufw default allow outgoing
ufw allow ssh
ufw allow http
ufw allow https
ufw allow 3306/tcp  # MySQL (restrict to localhost if possible)
ufw enable
ufw status verbose
```

### 2.3 Timezone & NTP
```bash
timedatectl set-timezone Asia/Dhaka
apt install -y chrony
systemctl enable --now chrony
chronyc sources
```

---

## 3. Software Installation

### 3.1 PHP 8.3 + Extensions
```bash
apt update && apt install -y software-properties-common
add-apt-repository -y ppa:ondrej/php
apt update

apt install -y \
    php8.3 php8.3-fpm php8.3-cli php8.3-common \
    php8.3-mysql php8.3-mbstring php8.3-xml \
    php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath \
    php8.3-intl php8.3-readline php8.3-soap \
    php8.3-sqlite3 php8.3-opcache php8.3-redis

# Verify
php -v
php -m | grep -E 'bcmath|ctype|curl|dom|fileinfo|filter|gd|hash|iconv|intl|mbstring|mysqlnd|openssl|pdo|pdo_mysql|session|tokenizer|xml|zip|zlib'
```

### 3.2 MySQL 8.0
```bash
apt install -y mysql-server
mysql_secure_installation

# Verify
mysql --version
systemctl status mysql
```

### 3.3 Nginx
```bash
apt install -y nginx
systemctl enable --now nginx
nginx -t
```

### 3.4 Node.js 20 (LTS)
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt install -y nodejs

# Verify
node -v
npm -v
```

### 3.5 Composer
```bash
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
composer --version
```

### 3.6 Certbot (Let's Encrypt)
```bash
apt install -y certbot python3-certbot-nginx
```

### 3.7 Monitoring Tools (Optional)
```bash
# Netdata (lightweight)
bash <(curl -Ss https://my-netdata.io/kickstart.sh)

# Or Prometheus + Node Exporter
# apt install -y prometheus-node-exporter
```

---

## 4. Database Configuration

### 4.1 MySQL Tuning (`/etc/mysql/mysql.conf.d/mysqld.cnf`)
```ini
[mysqld]
# Basic
bind-address = 127.0.0.1
port = 3306
max_connections = 200

# InnoDB
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 1
innodb_flush_method = O_DIRECT
innodb_file_per_table = 1

# Binary logging (for replication if needed)
log_bin = /var/log/mysql/mysql-bin.log
expire_logs_days = 7
max_binlog_size = 100M

# Slow query log
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2

# Character set
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
```

```bash
systemctl restart mysql
```

### 4.2 Create Application Database
```sql
CREATE DATABASE clothing_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'clothing_store_user'@'localhost' IDENTIFIED BY 'STRONG_RANDOM_PASSWORD';
GRANT ALL PRIVILEGES ON clothing_store.* TO 'clothing_store_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 5. PHP-FPM Configuration

### `/etc/php/8.3/fpm/pool.d/www.conf`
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

# Security
php_admin_value[disable_functions] = exec,passthru,shell_exec,system,proc_open,popen
php_admin_value[open_basedir] = /var/www/clothing-store:/tmp:/var/lib/php/sessions
```

```bash
systemctl restart php8.3-fpm
systemctl enable php8.3-fpm
```

### OPcache (`/etc/php/8.3/fpm/conf.d/10-opcache.ini`)
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.revalidate_freq=0
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=1
```

---

## 6. Nginx Configuration

### SSL with Cloudflare Origin CA
1. Generate at Cloudflare Dashboard → SSL/TLS → Origin Server
2. Save cert/key:
   ```bash
   mkdir -p /etc/ssl/certs /etc/ssl/private
   # Save cert as /etc/ssl/certs/clothing-store.pem
   # Save key as /etc/ssl/private/clothing-store.key
   chmod 600 /etc/ssl/private/clothing-store.key
   ```

### Site Config: `/etc/nginx/sites-available/clothing-store`
```nginx
# Redirect HTTP → HTTPS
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
    index index.php;

    # SSL - Cloudflare Origin CA
    ssl_certificate /etc/ssl/certs/clothing-store.pem;
    ssl_certificate_key /etc/ssl/private/clothing-store.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;

    # Security Headers
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header Referrer-Policy strict-origin-when-cross-origin;
    add_header Permissions-Policy "camera=(), microphone=(), geolocation=()";

    # HSTS
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload";

    # Gzip
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml application/json application/javascript application/xml+rss application/atom+xml image/svg+xml;

    # Static Assets - Long-term caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|svg|webp|avif)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
        try_files $uri =404;
    }

    # Favicon
    location = /favicon.ico { access_log off; log_not_found off; }

    # Robots & Sitemap
    location = /robots.txt { access_log off; log_not_found off; }
    location = /sitemap.xml { access_log off; log_not_found off; }

    # Main
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
        fastcgi_read_timeout 60s;
        fastcgi_buffers 16 16k;
        fastcgi_buffer_size 32k;
    }

    # Deny hidden files
    location ~ /\.(?!well-known) {
        deny all;
    }

    # Block sensitive files
    location ~ /\.(env|git|htaccess|htpasswd|sql|log) {
        deny all;
    }

    # Block backup files
    location ~* \.(bak|backup|sql|old|orig)$ {
        deny all;
    }
}
```

```bash
ln -sf /etc/nginx/sites-available/clothing-store /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx
```

---

## 7. Laravel Application Setup

### 7.1 Directory Structure
```bash
mkdir -p /var/www/clothing-store/{releases,shared}
mkdir -p /var/www/clothing-store/shared/storage
mkdir -p /var/www/clothing-store/shared/bootstrap/cache
mkdir -p /var/www/clothing-store/shared/.env
chown -R www-data:www-data /var/www/clothing-store
chmod -R 775 /var/www/clothing-store/shared/storage
chmod -R 775 /var/www/clothing-store/shared/bootstrap/cache
```

### 7.2 Deploy (using deploy.sh or manual)
See `PRODUCTION_DEPLOYMENT_GUIDE.md` for full deployment procedure.

---

## 8. Systemd Services

### 8.1 Queue Worker
```ini
# /etc/systemd/system/laravel-queue-worker.service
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
Environment=APP_ENV=production

[Install]
WantedBy=multi-user.target
```

```bash
systemctl daemon-reload
systemctl enable --now laravel-queue-worker
systemctl status laravel-queue-worker
```

### 8.2 Scheduler (Cron)
```bash
# As www-data
crontab -u www-data -e
# Add:
* * * * * cd /var/www/clothing-store/current && php artisan schedule:run >> /dev/null 2>&1
```

---

## 9. Log Rotation

### `/etc/logrotate.d/laravel`
```bash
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

### `/etc/logrotate.d/laravel-queue`
```bash
/var/log/laravel-queue-worker*.log {
    daily
    missingok
    rotate 7
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
}
```

---

## 10. Monitoring & Alerting

### 10.1 Uptime Monitoring
- **UptimeRobot** (free): Monitor `/up`, `/shop`, `/checkout` every 5 min
- **BetterStack**: More detailed, includes SSL expiry alerts

### 10.2 Error Tracking
```bash
# Sentry
composer require sentry/sentry-laravel
php artisan sentry:publish --dsn=YOUR_DSN
```

### 10.3 VPS Monitoring
- **Netdata**: `bash <(curl -Ss https://my-netdata.io/kickstart.sh)`
- **Prometheus + Grafana**: For advanced metrics
- **Disk Space Alert**: `df -h` cron with mail alert

---

## 11. Security Hardening

### 11.1 SSH Hardening
```bash
# /etc/ssh/sshd_config
PermitRootLogin no
PasswordAuthentication no
PubkeyAuthentication yes
MaxAuthTries 3
ClientAliveInterval 300
ClientAliveCountMax 2
```

```bash
systemctl reload ssh
```

### 11.2 Fail2Ban
```bash
apt install -y fail2ban

# /etc/fail2ban/jail.local
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5

[sshd]
enabled = true
port = ssh
filter = sshd
logpath = /var/log/auth.log
maxretry = 3

[nginx-http-auth]
enabled = true
filter = nginx-http-auth
port = http,https
logpath = /var/log/nginx/error.log
```

```bash
systemctl enable --now fail2ban
```

### 11.3 File Permissions
```bash
# Application
chown -R www-data:www-data /var/www/clothing-store/current
find /var/www/clothing-store/current -type f -exec chmod 644 {} \;
find /var/www/clothing-store/current -type d -exec chmod 755 {} \;

# Storage & Cache writable
chmod -R 775 /var/www/clothing-store/shared/storage
chmod -R 775 /var/www/clothing-store/shared/bootstrap/cache
chown -R www-data:www-data /var/www/clothing-store/shared
```

---

## 12. Backup Verification

### Monthly Restore Test Checklist
- [ ] Restore latest backup to staging VM
- [ ] Run `php artisan migrate --force`
- [ ] Run `php artisan test --parallel`
- [ ] Verify 5 critical orders can be loaded
- [ ] Verify bKash TrxID uniqueness
- [ ] Verify stock levels match production
- [ ] Document restore time & any issues

---

## 13. Cloudflare Configuration

### DNS
| Type | Name | Content | Proxy |
|------|------|---------|-------|
| A | @ | VPS_IP | Proxied |
| A | www | VPS_IP | Proxied |

### SSL/TLS
- **SSL/TLS Mode**: Full (Strict)
- **Always Use HTTPS**: On
- **Automatic HTTPS Rewrites**: On
- **Minimum TLS Version**: TLS 1.2

### Security
- **Security Level**: Medium
- **Challenge Passage**: 30 min
- **Browser Integrity Check**: On
- **Bot Fight Mode**: On (free tier)

### Rules
- **Rate Limiting**: `/checkout` → 10 req/min per IP
- **Bot Management**: Block known bad bots

---

## 13. Checklist Summary

| Task | Status |
|------|--------|
| VPS provisioned (Singapore) | ☐ |
| OS updated, user created | ☐ |
| Firewall configured | ☐ |
| PHP 8.3 + extensions installed | ☐ |
| MySQL 8 installed & tuned | ☐ |
| Nginx + SSL configured | ☐ |
| PHP-FPM tuned | ☐ |
| Database created & migrated | ☐ |
| Application deployed | ☐ |
| Queue worker service running | ☐ |
| Scheduler cron active | ☐ |
| Log rotation configured | ☐ |
| Backup script + cron active | ☐ |
| Cloudflare DNS + SSL + Rules | ☐ |
| Uptime monitoring active | ☐ |
| Error tracking configured | ☐ |
| Fail2Ban active | ☐ |
| Monthly restore test scheduled | ☐ |

---

*Document Version: 1.0*  
*Last Updated: 2026-12-05*