# Production Risk Register
## Laravel 12 Men's Fashion E-Commerce Platform

**Last Updated:** 2026-12-05  
**Next Review:** 2027-01-05  
**Owner:** DevOps Lead

---

## Risk Scoring Matrix

| Likelihood | Impact | Score | Priority |
|------------|--------|-------|----------|
| Almost Certain (5) | Catastrophic (5) | 25 | **CRITICAL** |
| Likely (4) | Major (4) | 16 | **HIGH** |
| Possible (3) | Moderate (3) | 9 | **MEDIUM** |
| Unlikely (2) | Minor (2) | 4 | **LOW** |
| Rare (1) | Insignificant (1) | 1 | **INFO** |

---

## Risk Register

| ID | Category | Risk Description | Likelihood | Impact | Score | Priority | Mitigation | Owner | Status |
|----|----------|------------------|------------|--------|-------|----------|------------|-------|--------|
| **R-01** | Infrastructure | VPS hardware failure / cloud provider outage | 2 | 5 | 10 | MEDIUM | Daily off-site backups; documented restore < 30 min; consider multi-AZ in future | DevOps | OPEN |
| **R-02** | Infrastructure | Disk full (logs, uploads, backups) | 3 | 4 | 12 | HIGH | Log rotation (14 days); backup retention 30 days; disk monitoring alert at 80% | DevOps | OPEN |
| **R-03** | Infrastructure | Network partition / DDoS | 2 | 4 | 8 | MEDIUM | Cloudflare DDoS protection; rate limiting on `/checkout`, `/track`, login | DevOps | OPEN |
| **R-04** | Database | MySQL crash / corruption | 2 | 5 | 10 | MEDIUM | Daily mysqldump + off-site; innodb_flush_log_at_trx_commit=1; monthly restore test | DevOps | OPEN |
| **R-05** | Database | Connection pool exhaustion | 2 | 4 | 8 | MEDIUM | max_connections=200; PHP-FPM pm.max_children=50; monitoring alert at 80% | DevOps | OPEN |
| **R-06** | Database | Migration failure on deploy | 2 | 4 | 8 | MEDIUM | Test migrations in staging; `php artisan migrate --pretend` in CI; rollback plan | DevOps | OPEN |
| **R-07** | Application | Queue worker crash / stall | 3 | 4 | 12 | HIGH | systemd `Restart=always`; `queue:restart` on deploy; `--max-time=3600`; monitoring alert if queue > 100 | DevOps | OPEN |
| **R-08** | Application | PHP-FPM OOM / crash | 2 | 4 | 8 | MEDIUM | pm.max_requests=500; memory_limit=256M; OPcache tuned; log monitoring | DevOps | OPEN |
| **R-09** | Application | Vite build failure on deploy | 2 | 3 | 6 | LOW | Build in CI; `npm run build` in deploy script; rollback if assets missing | DevOps | OPEN |
| **R-10** | Security | SQL Injection | 1 | 5 | 5 | LOW | Eloquent ORM only; no raw queries with user input; CSP headers | Dev | CLOSED |
| **R-11** | Security | XSS (Stored/Reflected) | 1 | 4 | 4 | LOW | Blade auto-escaping; HTML Purifier on rich text; CSP | Dev | CLOSED |
| **R-12** | Security | CSRF | 1 | 4 | 4 | LOW | Laravel CSRF tokens on all forms; VerifyCsrfToken middleware | Dev | CLOSED |
| **R-13** | Security | IDOR / Broken Access Control | 2 | 4 | 8 | MEDIUM | Policies on all models; Filament policies; route middleware | Dev | OPEN |
| **R-14** | Security | bKash TrxID Reuse / Fraud | 2 | 5 | 10 | MEDIUM | Unique DB constraint (case-insensitive); admin manual verification required | Dev | OPEN |
| **R-15** | Security | Coupon Abuse | 2 | 3 | 6 | LOW | Per-phone limit (DB unique); usage limit; expiry dates; admin audit log | Dev | OPEN |
| **R-16** | Security | Admin Account Compromise | 2 | 5 | 10 | MEDIUM | Strong passwords; 2FA recommended; admin idle timeout; audit log | DevOps | OPEN |
| **R-17** | Security | File Upload Vulnerability | 2 | 4 | 8 | MEDIUM | MIME validation; extension allowlist; storage outside webroot; no PHP execution in storage | Dev | OPEN |
| **R-18** | Security | Sensitive Data Exposure | 2 | 5 | 10 | MEDIUM | APP_DEBUG=false; no secrets in logs; .env not in repo; encrypted backups | DevOps | OPEN |
| **R-19** | Business Logic | Stock Overselling | 2 | 5 | 10 | MEDIUM | `lockForUpdate()` in StockService; unsigned stock column; DB constraint | Dev | OPEN |
| **R-20** | Business Logic | Double Stock Release | 2 | 4 | 8 | MEDIUM | `stock_released_at` timestamp guard; transition validation | Dev | OPEN |
| **R-21** | Business Logic | Duplicate Order Submission | 2 | 4 | 8 | MEDIUM | Idempotency token (10-min cache); DB unique on TrxID | Dev | OPEN |
| **R-22** | Business Logic | Price Tampering | 2 | 5 | 10 | MEDIUM | Server-side `PricingService::calculate()`; never trust client totals | Dev | OPEN |
| **R-23** | Business Logic | Coupon Race Condition | 2 | 3 | 6 | LOW | `lockForUpdate()` on coupon; DB unique on (coupon_id, phone) | Dev | OPEN |
| **R-23** | Business Logic | Meta Pixel Duplicate Purchase | 2 | 3 | 6 | LOW | `pixel_purchase_event_id` on Order; check before firing | Dev | OPEN |
| **R-24** | Third Party | Cloudflare Outage | 1 | 4 | 4 | LOW | DNS failover not configured; document manual DNS switch | DevOps | OPEN |
| **R-25** | Third Party | MySQL Upgrade Breaking Change | 1 | 4 | 4 | LOW | Pin MySQL version; test upgrades in staging | DevOps | OPEN |
| **R-26** | Third Party | PHP Extension Missing | 1 | 4 | 4 | LOW | Document required extensions; CI checks | DevOps | OPEN |
| **R-27** | Operational | Deploy Failure (No Rollback) | 2 | 5 | 10 | MEDIUM | Atomic symlink switch; `deploy.sh` has auto-rollback on health check fail | DevOps | OPEN |
| **R-28** | Operational | Secret Leak (.env in repo) | 1 | 5 | 5 | LOW | .env in .gitignore; CI checks; rotate keys if leaked | DevOps | OPEN |
| **R-29** | Operational | Certificate Expiry | 2 | 4 | 8 | MEDIUM | Cloudflare Origin CA auto-renew; monitor SSL expiry | DevOps | OPEN |
| **R-30** | Operational | Backup Failure Silent | 2 | 5 | 10 | MEDIUM | Cron exit code monitoring; weekly restore test; alert on failure | DevOps | OPEN |
| **R-30** | Operational | Log Rotation Failure | 2 | 3 | 6 | LOW | logrotate configured; disk alert at 80% | DevOps | OPEN |

---

## High Priority Risks (Score ≥ 10)

| ID | Risk | Mitigation Status |
|----|------|-------------------|
| R-02 | Disk full | ✅ Log rotation + monitoring configured |
| R-04 | MySQL crash | ✅ Daily backup + monthly restore test |
| R-07 | Queue worker stall | ✅ systemd restart + monitoring |
| R-14 | bKash fraud | ✅ DB unique constraint + manual verification |
| R-16 | Admin compromise | ⚠️ 2FA recommended, idle timeout active |
| R-18 | Data exposure | ✅ APP_DEBUG=false, .env secured |
| R-19 | Stock overselling | ✅ Row locking + unsigned column |
| R-20 | Double stock release | ✅ `stock_released_at` guard |
| R-21 | Duplicate orders | ✅ Idempotency + DB constraints |
| R-22 | Price tampering | ✅ Server-side calculation |
| R-27 | Deploy failure | ✅ Atomic deploy + auto-rollback |
| R-30 | Backup failure | ⚠️ Monitoring alert needed |

---

## Residual Risk Acceptance

| ID | Accepted Risk | Justification |
|----|---------------|---------------|
| R-24 | Cloudflare outage | Low probability; manual DNS switch documented |
| R-25 | MySQL upgrade break | Pinned version; staging test before upgrade |
| R-09 | Vite build fail | CI catches; rollback < 5 min |
| R-15 | Coupon abuse | Per-phone DB unique + admin audit |
| R-23 | Pixel duplicate | Event ID dedup + low business impact |

---

## Mitigation Tracking

| Mitigation | Target Date | Status |
|------------|-------------|--------|
| Add queue monitoring alert (R-07) | 2026-12-10 | TODO |
| Configure backup failure alert (R-30) | 2026-12-10 | TODO |
| Enable 2FA for admin users (R-16) | 2026-12-15 | TODO |
| Implement file upload magic-bytes check (R-17) | 2026-12-20 | TODO |
| Monthly restore test calendar invite | 2026-12-15 | TODO |
| Load test (50 concurrent) | 2026-12-20 | TODO |

---

## Incident Response Plan

### Severity Levels
| Level | Definition | Response Time | Escalation |
|-------|------------|---------------|------------|
| SEV-1 | Site down / Data loss / Payment broken | 15 min | DevOps Lead → CTO |
| SEV-2 | Major feature broken / Performance degraded | 1 hour | DevOps Lead |
| SEV-3 | Minor bug / Cosmetic issue | Next business day | Dev Team |

### Runbooks
- **SEV-1 Site Down**: Check Nginx/PHP-FPM/MySQL → Check queue → Check Cloudflare → Rollback if deploy-related
- **SEV-1 DB Corruption**: Stop app → Restore from latest backup → Verify → Restart
- **SEV-2 Queue Stuck**: `php artisan queue:restart` → Check failed jobs → Check worker logs
- **SEV-2 High Error Rate**: Check Sentry → Check logs → Check recent deploy → Rollback if needed

---

## Compliance & Audit

| Requirement | Status | Evidence |
|-------------|--------|----------|
| PCI DSS (not applicable - no card data) | N/A | Only COD + manual bKash |
| GDPR (EU) | N/A | Bangladesh only |
| Bangladesh Data Protection | ✅ | Local hosting, data residency |
| OWASP Top 10 | ✅ | Verified in audit |
| Audit Log Retention | ✅ | Spatie Activitylog, 1 year |

---

## Approval

| Role | Name | Signature | Date |
|------|------|-----------|------|
| DevOps Lead | | | |
| Security Officer | | | |
| Application Owner | | | |
| CTO / Technical Director | | | |

---

*Document Version: 1.0*  
*Review Cycle: Monthly*  
*Next Review: 2027-01-05*