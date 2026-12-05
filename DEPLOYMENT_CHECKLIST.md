# Deployment Checklist
## Laravel 12 E-Commerce — Production Deployment

**Environment:** Production  
**Date:** ___________  
**Deployer:** ___________  
**Release Tag:** ___________

---

## Phase 0: Pre-Deployment

### Infrastructure Ready
- [ ] VPS provisioned (Singapore, 4 vCPU, 4GB RAM, 50GB NVMe)
- [ ] Ubuntu 24.04 LTS installed
- [ ] Non-root `deploy` user with sudo
- [ ] SSH key authentication only (root login disabled)
- [ ] UFW firewall: 22, 80, 443 allowed
- [ ] Fail2Ban active
- [ ] Timezone: Asia/Dhaka, NTP synced

### Software Stack
- [ ] PHP 8.3 + all required extensions
- [ ] MySQL 8.0 installed & tuned
- [ ] Nginx installed
- [ ] Node.js 20 LTS
- [ ] Composer 2.x
- [ ] Certbot installed

### Application Ready
- [ ] Release tag approved and tested
- [ ] All 193 tests pass locally
- [ ] Laravel Pint passes
- [ ] Production build successful
- [ ] No `APP_DEBUG=true` in code

### Secrets Prepared
- [ ] `APP_KEY` generated
- [ ] Database password generated
- [ ] bKash number configured
- [ ] Meta Pixel ID configured
- [ ] Admin credentials prepared
- [ ] Mail SMTP credentials ready

### Infrastructure Services
- [ ] Cloudflare DNS configured
- [ ] Cloudflare SSL: Full (Strict)
- [ ] Cloudflare Origin CA cert installed
- [ ] S3/R2 bucket for backups created
- [ ] Uptime monitoring configured
- [ ] Error tracking (Sentry) DSN ready

---

## Phase 1: Pre-Deploy (Local)

- [ ] Run full test suite: `./vendor/bin/pest --parallel`
- [ ] Run random order: `./vendor/bin/pest --order-by=random`
- [ ] Run lint: `./vendor/bin/pint --test`
- [ ] Build assets: `npm run build`
- [ ] Verify `composer.lock` committed
- [ ] Tag release: `git tag -a v1.x.x -m "Release v1.x.x"`
- [ ] Push tag: `git push origin v1.x.x`

---

## Phase 2: Server-Side Deploy

### 2.1 Maintenance Mode (Optional for Major Releases)
```bash
cd /var/www/clothing-store/current
php artisan down --message="Deploying update" --retry=60
```
- [ ] Maintenance mode enabled
- [ ] Health endpoint `/up` returns 503

### 2.2 Code Deployment
```bash
cd /var/www/clothing-store
git fetch origin
git reset --hard origin/main  # or specific tag
```
- [ ] Code updated to target release

### 2.3 Dependencies
```bash
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
```
- [ ] Composer install successful (no dev packages)

### 2.4 Frontend Build
```bash
npm ci --prefer-offline --no-audit --no-fund
npm run build
```
- [ ] Vite build successful
- [ ] Assets in `public/build/` with hashes

### 2.5 Environment & Symlinks
```bash
# .env already linked from shared
php artisan storage:link
```
- [ ] `.env` linked from shared
- [ ] `public/storage` symlink created

### 2.6 Database Migrations
```bash
php artisan migrate --force --no-interaction
```
- [ ] All migrations applied
- [ ] No migration errors

### 2.6 Cache Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:cache-components
```
- [ ] All caches rebuilt

### 2.6 Queue & Services
```bash
php artisan queue:restart
sudo systemctl reload php8.3-fpm
```
- [ ] Queue workers restarted
- [ ] PHP-FPM reloaded

### 2.7 Health Check
```bash
curl -sf http://localhost/up
curl -sf https://yourdomain.com/up
```
- [ ] `/up` returns 200
- [ ] HTTPS responds correctly

### 2.8 Disable Maintenance Mode
```bash
php artisan up
```
- [ ] Maintenance mode disabled
- [ ] Homepage accessible

---

## Phase 3: Post-Deploy Verification

### Smoke Tests (Run All)
| # | Test | Pass/Fail |
|---|------|-----------|
| 1 | Homepage loads | ☐ |
| 2 | Shop page loads | ☐ |
| 3 | Product detail + variants | ☐ |
| 4 | Cart add/remove | ☐ |
| 5 | COD checkout flow | ☐ |
| 6 | bKash checkout flow | ☐ |
| 7 | Admin login | ☐ |
| 8 | Order approval (COD) | ☐ |
| 9 | bKash verification | ☐ |
| 10 | Shipping action | ☐ |
| 11 | Delivery marking | ☐ |
| 12 | COD collection | ☐ |
| 13 | Order tracking | ☐ |
| 14 | Sitemap.xml valid | ☐ |
| 15 | robots.txt valid | ☐ |
| 16 | `/up` endpoint | ☐ |
| 17 | HTTPS redirect | ☐ |
| 18 | CSP headers present | ☐ |
| 19 | Mobile responsive (360px) | ☐ |
| 20 | Queue worker active | ☐ |

### Critical Business Flows
- [ ] Place COD order → Admin approve → Ship → Deliver → Collect COD
- [ ] Place bKash order → Admin verify → Ship → Deliver
- [ ] Cancel order → Stock released
- [ ] Return with restock → Stock restored

---

## Phase 4: Post-Deploy Monitoring (First 2 Hours)

| Check | Interval | Tool |
|-------|----------|------|
| Application logs | Continuous | `tail -f storage/logs/laravel.log` |
| Queue worker | Every 5 min | `systemctl status laravel-queue-worker` |
| Error rate | Continuous | Sentry / Logs |
| Response time | Every 5 min | UptimeRobot / curl |
| Database connections | Every 10 min | `mysqladmin processlist` |
| Disk space | Every 30 min | `df -h` |
| Memory usage | Every 30 min | `free -h` |

---

## Rollback Procedure (If Needed)

```bash
# 1. Stop queue
sudo systemctl stop laravel-queue-worker

# 2. Switch to previous release
cd /var/www/clothing-store/releases
PREV=$(ls -1t | head -n 2 | tail -n 1)
ln -nfs "/var/www/clothing-store/releases/$PREV" /var/www/clothing-store/current

# 3. Reload PHP-FPM
sudo systemctl reload php8.3-fpm

# 4. Restart queue
sudo systemctl start laravel-queue-worker

# 5. Health check
curl -sf http://localhost/up
```

- [ ] Rollback tested in staging
- [ ] Rollback completed in < 5 min

---

## Sign-Off

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Deployer | | | |
| DevOps Lead | | | |
| Application Owner | | | |

---

## Emergency Contacts

| Role | Name | Phone | Slack/Email |
|------|------|-------|-------------|
| DevOps On-Call | | | |
| DBA | | | |
| Application Owner | | | |
| Cloudflare Support | | | |

---

*Document Version: 1.0*  
*Last Updated: 2026-12-05*