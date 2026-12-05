import { test, expect } from '@playwright/test';

test.describe('Deepcheck Storefront Routes, Banners & Error Pages', () => {
  test('homepage renders active banners cleanly with loaded images', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    await expect(page.locator('body')).toContainText('Elevated Menswear for Every Season');
    await expect(page.locator('body')).toContainText('Products & Combo Deals');
    await expect(page.locator('body')).toContainText('New Arrivals');

    const bannerImgs = page.locator('.home-banner-card__image');
    const count = await bannerImgs.count();
    expect(count).toBe(3);

    for (let i = 0; i < count; i++) {
      const naturalWidth = await bannerImgs.nth(i).evaluate((img: HTMLImageElement) => img.naturalWidth);
      expect(naturalWidth).toBeGreaterThan(0);
    }

    expect(pageErrors).toEqual([]);
  });

  test('/track renders cleanly without server or Alpine errors', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    const resp = await page.goto('/track');
    expect(resp?.status()).toBe(200);
    await page.waitForLoadState('networkidle');

    await expect(page.getByRole('heading', { name: /Track Your Order/i })).toBeVisible();
    await page.locator('#orderNumber').fill('0000000000');
    await page.locator('#phone').fill('01712345678');
    await page.getByRole('button', { name: /Track Order/i }).click();
    await expect(page.locator('body')).toContainText('Order not found', { timeout: 5000 });

    expect(pageErrors).toEqual([]);
  });

  test('unknown route renders custom branded 404 page', async ({ page }) => {
    const resp = await page.goto('/this-route-does-not-exist-check');
    expect(resp?.status()).toBe(404);
    await expect(page.locator('.error-code')).toHaveText('404');
    await expect(page.locator('body')).toContainText('R & M Fashion House');
    await expect(page.getByRole('link', { name: /Products & Combos/i })).toBeVisible();
  });

  test('/shop loads all 15 curated products across pagination with loaded images and zero runtime errors', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    const resp = await page.goto('/shop');
    expect(resp?.status()).toBe(200);
    await page.waitForLoadState('networkidle');

    const page1Imgs = page.locator('.store-product-card img');
    const page1Count = await page1Imgs.count();
    expect(page1Count).toBe(12);

    for (let i = 0; i < page1Count; i++) {
      await page1Imgs.nth(i).scrollIntoViewIfNeeded();
      await expect(page1Imgs.nth(i)).toHaveJSProperty('complete', true);
      const naturalWidth = await page1Imgs.nth(i).evaluate((img: HTMLImageElement) => img.naturalWidth);
      expect(naturalWidth).toBeGreaterThan(0);
    }

    const resp2 = await page.goto('/shop?page=2');
    expect(resp2?.status()).toBe(200);
    await page.waitForLoadState('networkidle');

    const page2Imgs = page.locator('.store-product-card img');
    const page2Count = await page2Imgs.count();
    expect(page2Count).toBe(3);

    for (let i = 0; i < page2Count; i++) {
      await page2Imgs.nth(i).scrollIntoViewIfNeeded();
      await expect(page2Imgs.nth(i)).toHaveJSProperty('complete', true);
      const naturalWidth = await page2Imgs.nth(i).evaluate((img: HTMLImageElement) => img.naturalWidth);
      expect(naturalWidth).toBeGreaterThan(0);
    }

    expect(pageErrors).toEqual([]);
  });

  test('/offers displays configured store bKash number 01713993667 when selected', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.goto('/offers');
    await page.waitForLoadState('networkidle');

    await page.getByRole('button', { name: 'Buy Now' }).click();
    await expect(page.locator('#offer-checkout')).toBeVisible();

    await page.locator('label', { hasText: 'bKash Send Money' }).click();
    await expect(page.locator('#offer-checkout')).toContainText('01713993667', { timeout: 10000 });
    await expect(page.locator('#offer-checkout')).toContainText('Send Money to 01713993667', { timeout: 10000 });

    expect(pageErrors).toEqual([]);
  });

  test('/checkout renders bKash Send Money live fields with 01713993667 and completes order', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.goto('/product/classic-cotton-crew-neck-t-shirt');
    await page.waitForLoadState('networkidle');
    await page.getByRole('button', { name: /Buy Now/i }).click();
    await page.waitForURL(/\/cart$/, { timeout: 10000 });
    await expect(page.locator('body')).toContainText('৳850.00');

    await page.getByRole('link', { name: /Proceed to Checkout/i }).click();
    await page.waitForURL(/\/checkout$/, { timeout: 10000 });
    await page.waitForLoadState('networkidle');

    // Select Dhaka -> pricing calculates live
    const dhakaOption = page.locator('#district_id option', { hasText: 'Dhaka' }).first();
    const dhakaVal = await dhakaOption.getAttribute('value');
    expect(dhakaVal).toBeTruthy();
    await page.locator('#district_id').selectOption(dhakaVal!);
    await expect(page.locator('body')).toContainText('70.00 BDT', { timeout: 5000 });
    await expect(page.locator('body')).toContainText('920.00 BDT', { timeout: 5000 });

    // Invalid coupon code displays feedback without breaking pricing
    await page.fill('input[placeholder="Enter coupon code"]', 'INVALIDCODE99');
    await page.getByRole('button', { name: 'Apply' }).click();
    await expect(page.locator('body')).toContainText('Coupon code is invalid, expired, or does not meet order requirements.', { timeout: 5000 });

    // Select bKash Send Money -> live reveal of Store bKash number & inputs
    await page.locator('label', { hasText: 'bKash Send Money' }).click();
    await expect(page.locator('#bkash_trxid')).toBeVisible({ timeout: 5000 });
    await expect(page.locator('body')).toContainText('01713993667');
    await expect(page.locator('body')).toContainText('Send Money to 01713993667');

    // Fill details & submit
    await page.fill('#name', 'Playwright Buyer');
    await page.fill('#phone', '01711223388');
    await page.fill('#area', 'Dhanmondi');
    await page.fill('#address', 'House 12, Road 6');
    const uniqueTrxId = 'TRX' + Date.now().toString().slice(-7);
    await page.fill('#bkash_trxid', uniqueTrxId);
    await page.fill('#bkash_sender', '01711223388');
    await page.fill('#bkash_amount', '920');

    await page.getByRole('button', { name: /Place Order/i }).click();
    await page.waitForURL(/\/order\/success\//, { timeout: 15000 });
    await expect(page.locator('h1')).toContainText('Order Confirmed!');
    await expect(page.locator('body')).toContainText('৳920.00');

    expect(pageErrors).toEqual([]);
  });

  test('/admin dashboard and key admin resources render cleanly without runtime errors', async ({ page }) => {
    test.setTimeout(60000);
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/admin/login');
    await page.waitForLoadState('domcontentloaded');

    await page.getByRole('textbox', { name: /Email address/i }).fill('jishovon.job@gmail.com');
    await page.getByRole('textbox', { name: /Password/i }).fill('12345678');
    await page.getByRole('button', { name: /Sign in/i }).click();

    await page.waitForURL(/\/admin$/, { timeout: 15000 });
    await expect(page.locator('body')).toContainText('Pending Actions', { timeout: 10000 });
    await expect(page.locator('body')).toContainText('Revenue Trend (Last 30 Days)', { timeout: 10000 });
    await expect(page.locator('body')).toContainText('Recent Orders', { timeout: 10000 });
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await expect(page.locator('body')).toContainText('Delivery Completion', { timeout: 10000 });
    await expect(page.locator('body')).not.toContainText('bKash needs setup');

    for (const adminPath of ['/admin/coupons', '/admin/offers', '/admin/orders', '/admin/products']) {
      const resp = await page.goto(adminPath, { waitUntil: 'domcontentloaded' });
      expect(resp?.status()).toBe(200);
      await expect(page.locator('h1').first()).toBeVisible({ timeout: 10000 });
    }

    expect(pageErrors).toEqual([]);
  });
});
