import { test, expect } from '@playwright/test';

test.describe('Navbar and /offers Promotional Landing Page', () => {
  test('desktop and mobile navbar render cleanly without wrapping or overflow', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    const navMetrics = await page.evaluate(() => {
      const links = Array.from(document.querySelectorAll('.store-header__primary a'));
      const rects = links.map((a) => ({
        text: a.textContent?.trim() ?? '',
        top: Math.round(a.getBoundingClientRect().top),
        height: Math.round(a.getBoundingClientRect().height),
      }));
      const brand = document.querySelector('.store-header__brand')?.getBoundingClientRect();
      const nav = document.querySelector('.store-header__primary')?.getBoundingClientRect();
      const actions = document.querySelector('.store-header__actions')?.getBoundingClientRect();
      return {
        rects,
        hasHorizontalOverflow: document.documentElement.scrollWidth > window.innerWidth,
        brandRight: brand ? Math.round(brand.right) : 0,
        navLeft: nav ? Math.round(nav.left) : 0,
        navRight: nav ? Math.round(nav.right) : 0,
        actionsLeft: actions ? Math.round(actions.left) : 0,
      };
    });

    expect(navMetrics.hasHorizontalOverflow).toBe(false);
    expect(navMetrics.rects.length).toBe(6);
    const tops = navMetrics.rects.map((r) => r.top);
    expect(Math.max(...tops) - Math.min(...tops)).toBeLessThanOrEqual(4);
    for (const rect of navMetrics.rects) {
      expect(rect.height).toBeLessThanOrEqual(48);
    }
    expect(navMetrics.brandRight).toBeLessThanOrEqual(navMetrics.navLeft);
    expect(navMetrics.navRight).toBeLessThanOrEqual(navMetrics.actionsLeft);

    const logoLoaded = await page.locator('.store-header__logo').evaluate((img: HTMLImageElement) => img.complete && img.naturalWidth > 0);
    expect(logoLoaded).toBe(true);

    // Mobile viewport check
    await page.setViewportSize({ width: 390, height: 844 });
    const mobileOverflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
    expect(mobileOverflow).toBe(false);

    await page.locator('.store-header__menu-toggle').click();
    await expect(page.locator('#mobile-navigation')).toBeVisible();
    await expect(page.locator('#mobile-navigation')).toContainText('Products & Combos');
  });

  test('customer completes full same-page checkout journey on /offers without redirect', async ({ page }) => {
    const consoleErrors: string[] = [];
    const pageErrors: string[] = [];
    page.on('console', (msg) => {
      if (msg.type() === 'error') consoleErrors.push(msg.text());
    });
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    await page.locator('.store-header__primary a.store-header__offers-link').click();
    await page.waitForLoadState('networkidle');
    consoleErrors.length = 0;

    await page.reload({ waitUntil: 'networkidle' });

    expect(page.url()).toMatch(/\/offers$/);
    await expect(page.locator('h1')).toContainText('Limited Time Offer');
    await expect(page.locator('body')).toContainText('790.00');
    await expect(page.locator('body')).toContainText('1,100.00');

    // Click Buy Now to reveal inline checkout on same page
    await page.getByRole('button', { name: 'Buy Now' }).click();
    await expect(page.locator('#offer-checkout')).toBeVisible();
    expect(page.url()).toMatch(/\/offers$/);

    // Toggle delivery zone and verify live pricing update
    await page.locator('input[type="radio"][value="outside_dhaka"]').check();
    await expect(page.locator('#offer-checkout')).toContainText('৳130.00');
    await expect(page.locator('#offer-checkout')).toContainText('৳920.00');

    await page.locator('input[type="radio"][value="inside_dhaka"]').check();
    await expect(page.locator('#offer-checkout')).toContainText('৳70.00');
    await expect(page.locator('#offer-checkout')).toContainText('৳860.00');

    // Fill checkout fields
    await page.fill('#offer-name', 'Playwright Buyer');
    await page.fill('#offer-phone', '01711223388');
    await page.fill('#offer-area', 'Dhanmondi');
    await page.fill('#offer-address', 'House 10, Road 4, Dhanmondi');

    // Ensure COD is selected and submit
    await page.locator('input[type="radio"][value="cod"]').check();
    await page.getByRole('button', { name: 'Confirm Order' }).click();

    await expect(page.locator('#offer-order-confirmation')).toBeVisible({ timeout: 15000 });
    await expect(page.locator('#offer-order-confirmation')).toContainText('Order Confirmed!');
    await expect(page.locator('#offer-order-confirmation')).toContainText('৳860.00');
    expect(page.url()).toMatch(/\/offers$/);

    expect(pageErrors).toEqual([]);
    expect(consoleErrors).toEqual([]);
  });
});
