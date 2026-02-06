const { test, expect } = require('@playwright/test');

test('basic test', async ({ page }) => {
  await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project');
  await expect(page).toHaveTitle(/Cartup/);
  
  // Test homepage
  await expect(page.locator('h1')).toContainText('Welcome');
  
  // Test navigation to shop
  await page.click('text=Shop');
  await expect(page).toHaveURL(/shop\.php/);
  
  console.log('✅ Homepage and shop navigation working!');
});
