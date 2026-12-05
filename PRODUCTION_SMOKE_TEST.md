# Production Smoke Test Checklist
## Laravel 12 E-Commerce — Post-Deploy Verification

**Environment:** Production  
**Date:** ___________  
**Tester:** ___________  
**Release:** ___________

---

## Instructions

1. Use **test data only** — no real payments
2. Create test orders, then cancel/delete them
3. Verify each step before proceeding
4. Document any failures with screenshots

---

## 1. Storefront — Public Pages

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 1.1 | Homepage | Visit `https://yourdomain.com` | 200 OK, brand visible, hero banner loads | ☐ |
| 1.2 | Shop (All) | Visit `/shop` | 200, product grid, filters visible | ☐ |
| 1.3 | Shop (Category) | Visit `/shop?category=shirts` | 200, filtered products | ☐ |
| 1.4 | Product Detail | Click any product | 200, images, price, variants, add to cart | ☐ |
| 1.5 | Product Variants | Select size/color | Price updates, stock shown | ☐ |
| 1.6 | Out of Stock | Find sold-out variant | "Out of stock" badge, disabled | ☐ |
| 1.7 | Low Stock | Find low-stock variant | "Low stock" hint visible | ☐ |
| 1.8 | Search | Use search bar | Results in < 500ms | ☐ |
| 1.9 | Search Suggestions | Type 2+ chars | JSON autocomplete | ☐ |
| 1.10 | Category Navigation | Click category in sidebar | Filtered results | ☐ |
| 1.11 | Price Filter | Set min/max price | Results filtered | ☐ |
| 1.12 | Sort | Change sort order | Results reorder | ☐ |
| 1.13 | Pagination | Go to page 2 | Correct products | ☐ |

---

## 2. Cart & Checkout

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 2.1 | Add to Cart | Click "Add to cart" | Drawer opens, count increments | ☐ |
| 2.2 | Cart Page | Visit `/cart` | Items, quantities, subtotal | ☐ |
| 2.3 | Update Quantity | Change qty in cart | Subtotal updates | ☐ |
| 2.4 | Remove Item | Click remove | Item gone, subtotal updates | ☐ |
| 2.5 | Coupon Valid | Apply valid coupon | Discount applied | ☐ |
| 2.6 | Coupon Invalid | Apply expired/invalid | Error shown | ☐ |
| 2.7 | COD Checkout | Select COD, fill form, submit | Order created, status=Pending | ☐ |
| 2.8 | bKash Checkout | Select bKash, enter TrxID, submit | Order created, status=Awaiting Verification | ☐ |
| 2.9 | bKash TrxID Duplicate | Submit same TrxID | Error: "Duplicate transaction ID" | ☐ |
| 2.10 | bKash Amount < Total | Enter less than total | Error: "bKash amount must be at least order total" | ☐ |
| 2.11 | Phone Validation | Enter invalid phone | Error shown | ☐ |
| 2.12 | District/Area Select | Select district → area | Areas filtered by district | ☐ |
| 2.13 | Delivery Charge | Select Dhaka vs Outside | Charge 70 vs 130 BDT | ☐ |
| 2.12 | Idempotency | Submit same form twice | Single order created | ☐ |
| 2.13 | Honeypot | Fill hidden field | Rejected | ☐ |
| 2.13 | Rate Limit | Submit 6x in 10 min | 429 / throttled | ☐ |

---

## 3. Order Success & Tracking

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 3.1 | Order Success Page | After checkout | Order number, details, tracking link | ☐ |
| 3.2 | Track Order (COD) | Visit `/track`, enter order# + phone | Order details, status=Pending | ☐ |
| 3.3 | Track Order (bKash) | Enter bKash order# + phone | Status=Awaiting Verification | ☐ |
| 3.4 | Wrong Phone | Enter wrong phone | Error: "Order not found" | ☐ |
| 3.5 | Order Number Format | Check order number | YYMMDD + 4-digit seq | ☐ |

---

## 4. Admin Panel — Order Management

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 4.1 | Admin Login | Visit `/admin`, login | Dashboard accessible | ☐ |
| 4.2 | Order List | Visit `/admin/orders` | Orders paginated, filterable | ☐ |
| 4.3 | Order Detail | Click order | All info, timeline, actions | ☐ |
| 4.4 | COD Approve | Click "Approve" on COD order | Status → Confirmed | ☐ |
| 4.5 | bKash Verify | Click "Verify bKash" | Status → Paid → Confirmed | ☐ |
| 4.6 | bKash Reject | Click "Reject bKash", enter reason | Status → Cancelled, stock released | ☐ |
| 4.7 | Process | Click "Process" on Confirmed | Status → Processing | ☐ |
| 4.8 | Ship | Click "Ship", enter courier + consignment | Status → Shipped | ☐ |
| 4.9 | Deliver | Click "Mark Delivered" | Status → Delivered | ☐ |
| 4.10 | COD Collect | Click "Collect COD" on Delivered COD | Payment → Paid | ☐ |
| 4.14 | Failed Delivery | Click "Failed Delivery" | Status → Failed Delivery | ☐ |
| 4.15 | Return (Delivered) | Click "Return", restock=true | Status → Returned, stock restored | ☐ |
| 4.15 | Return (Failed) | Click "Return" on Failed Delivery | Default restock=true | ☐ |
| 4.16 | Cancel Order | Click "Cancel", enter reason | Status → Cancelled, stock released | ☐ |
| 4.17 | Double Cancel | Cancel already cancelled | Error: "Invalid transition" | ☐ |
| 4.18 | Add Note | Click "Add Note" | Note in timeline | ☐ |
| 4.19 | Print Invoice | Click "Print Invoice" | PDF generated | ☐ |
| 4.19 | Export CSV | Click "Export" | CSV downloaded | ☐ |

---

## 5. Admin Panel — Other Resources

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 5.1 | Products | `/admin/products` | CRUD, variants, images | ☐ |
| 5.2 | Categories | `/admin/categories` | Hierarchy, translations | ☐ |
| 5.3 | Customers | `/admin/customers` | Blacklist/unblacklist | ☐ |
| 5.4 | Coupons | `/admin/coupons` | Create, limits, per-phone | ☐ |
| 5.4 | Pages | `/admin/pages` | Static content | ☐ |
| 5.5 | Banners | `/admin/banners` | Hero/sidebar, dates | ☐ |
| 5.6 | Settings | `/admin/settings` | All tabs save | ☐ |
| 5.6 | SEO Manager | `/admin/seo-manager` | Meta, robots.txt, sitemap | ☐ |

---

## 6. SEO & Technical

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 6.1 | Sitemap.xml | Visit `/sitemap.xml` | Valid XML, products/cats/pages | ☐ |
| 6.2 | robots.txt | Visit `/robots.txt` | Valid, disallows admin/cart/checkout | ☐ |
| 6.3 | JSON-LD | Product page source | `Product` schema, BDT currency | ☐ |
| 6.4 | Open Graph | Product page source | og:title, og:image, og:price | ☐ |
| 6.5 | Canonical URLs | All pages | Self-referencing canonical | ☐ |
| 6.6 | CSP Headers | `curl -I` | CSP, HSTS, X-Frame-Options | ☐ |
| 6.7 | HTTPS Redirect | `curl -I http://` | 301 to HTTPS | ☐ |
| 6.8 | Mobile Viewport | Chrome DevTools 360px | No horizontal scroll | ☐ |

---

## 7. Payments (Test Mode Only)

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 7.1 | COD Flow | Place COD order → Approve → Ship → Deliver → Collect | Full cycle complete | ☐ |
| 7.2 | bKash Flow | Place bKash → Verify → Ship → Deliver | Full cycle complete | ☐ |
| 7.3 | bKash Reject | Place bKash → Reject → Stock restored | Stock released | ☐ |
| 7.4 | Duplicate TrxID | Submit same TrxID twice | Second rejected | ☐ |
| 7.5 | TrxID Case Insensitive | Submit "ABC123" then "abc123" | Second rejected | ☐ |

---

## 8. Admin Roles & Permissions

| # | Test | Role | Expected | Pass/Fail |
|---|------|------|----------|-----------|
| 8.1 | Owner | Owner | All access | ☐ |
| 8.2 | Admin | Admin | Orders, Products, Customers, Coupons, Settings, SEO | ☐ |
| 8.3 | Manager | Manager | Orders, Products, Categories, Customers, Coupons | ☐ |
| 8.4 | Staff | Staff | View only, no delete/settings | ☐ |
| 8.5 | Cross-role | Staff | Cannot access `/admin/users` | ☐ |
| 8.6 | Cross-role | Manager | Cannot manage roles | ☐ |

---

## 9. Edge Cases & Error Handling

| # | Test | Steps | Expected | Pass/Fail |
|---|------|-------|----------|-----------|
| 9.1 | Inactive Product | Visit `/product/inactive-slug` | 404 | ☐ |
| 9.2 | Inactive Category | Visit `/shop?category=inactive` | Empty results | ☐ |
| 9.3 | Deleted Variant in Cart | Add to cart → admin deactivates → checkout | Removed from cart | ☐ |
| 9.4 | Stock Race | Two users buy last item | One succeeds, one fails | ☐ |
| 9.5 | Large Cart | Add 50 items | No performance issue | ☐ |
| 9.6 | Session Expiry | Leave cart 24h → return | Cart preserved | ☐ |
| 9.7 | Locale Toggle | Switch EN/BN → reload | Persists via cookie | ☐ |
| 9.8 | Announcement Bar | Enable in settings | Shows on all pages | ☐ |

---

## 10. Performance Spot Checks

| # | Test | Tool | Target | Pass/Fail |
|---|------|------|--------|-----------|
| 10.1 | Homepage Load | Chrome DevTools | < 2s, < 150KB gzipped | ☐ |
| 10.2 | Shop Page Load | Chrome DevTools | < 2s | ☐ |
| 10.3 | Product Page Load | Chrome DevTools | < 2s | ☐ |
| 10.4 | API Response | `time curl` | < 500ms | ☐ |
| 10.5 | Query Count (Home) | Laravel Debugbar | ≤ 16 | ☐ |
| 10.6 | Query Count (Shop) | Laravel Debugbar | ≤ 14 | ☐ |

---

## 10. Critical Data Integrity

| # | Test | Verification | Pass/Fail |
|---|------|--------------|-----------|
| 10.1 | Stock never negative | Check DB after all tests | ☐ |
| 10.2 | Order numbers unique | `SELECT COUNT(DISTINCT order_number) = COUNT(*)` | ☐ |
| 10.3 | bKash TrxID unique | `SELECT COUNT(DISTINCT bkash_trxid) = COUNT(*)` | ☐ |
| 10.4 | Coupon usage per-phone | Check `coupon_usages` | ☐ |
| 10.5 | Stock released on cancel | Check variant stock | ☐ |
| 10.6 | Stock released on return | Check variant stock | ☐ |
| 10.7 | Meta Pixel event ID persisted | Check `orders.pixel_purchase_event_id` | ☐ |

---

## Summary

| Category | Total | Passed | Failed | Notes |
|----------|-------|--------|--------|-------|
| Storefront | 13 | | | |
| Cart & Checkout | 13 | | | |
| Order Success/Track | 5 | | | |
| Admin Orders | 19 | | | |
| Other Admin | 7 | | | |
| SEO/Technical | 8 | | | |
| Payments | 5 | | | |
| Roles/Permissions | 6 | | | |
| Edge Cases | 8 | | | |
| Performance | 6 | | | |
| Data Integrity | 7 | | | |
| **TOTAL** | **111** | | | |

---

## Sign-Off

| Role | Name | Signature | Date |
|------|------|-----------|------|
| QA Tester | | | |
| DevOps | | | |
| Product Owner | | | |

---

## Failure Log

| # | Test ID | Description | Severity | Resolution |
|---|---------|-------------|----------|------------|
| 1 | | | | |
| 2 | | | | |
| 3 | | | | |

---

*Document Version: 1.0*  
*Last Updated: 2026-12-05*