import { test, expect } from '@playwright/test';

test.describe('Product Page (/product/heavyweight-cotton-hoodie)', () => {
  test('renders clean HTML description, dual Add to Cart & Buy Now buttons, add-to-cart animation, and Buy Now redirect to /cart', async ({ page }) => {
    const pageErrors: string[] = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/product/heavyweight-cotton-hoodie');
    await page.waitForLoadState('networkidle');

    // 1. Short description & description render as clean HTML, not literal <p> tags
    const shortDesc = page.locator('.product-page__short-description');
    await expect(shortDesc).toBeVisible();
    await expect(shortDesc).toContainText('Premium heavyweight cotton hoodie.');
    await expect(shortDesc).not.toContainText('<p>');

    // 2. Dual buttons visible: Add to Cart + Buy Now
    const addToCartBtn = page.getByRole('button', { name: /Add to Cart/i });
    const buyNowBtn = page.getByRole('button', { name: /Buy Now/i });
    await expect(addToCartBtn).toBeVisible();
    await expect(buyNowBtn).toBeVisible();

    // 3. Click Add to Cart -> noticeable animation + toast + cart count badge update
    await addToCartBtn.click();
    await expect(page.getByRole('button', { name: /Added!/i })).toBeVisible({ timeout: 5000 });
    await expect(page.locator('#store-toast')).toHaveClass(/is-visible/);
    await expect(page.locator('#cart-count')).toHaveText('1');

    // 4. Click Buy Now -> adds to cart and redirects to /cart
    await buyNowBtn.click();
    await page.waitForURL(/\/cart$/, { timeout: 10000 });
    await expect(page.locator('body')).toContainText('Heavyweight Cotton Hoodie');

    expect(pageErrors).toEqual([]);
  });
});
