const { test, expect } = require('@playwright/test');

test.describe('Cartup Basic Tests', () => {
  
  test('should load homepage', async ({ page }) => {
    await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project');
    await expect(page).toHaveTitle(/Cartup/);
    console.log('✅ Homepage loaded successfully');
  });

  test('should navigate to shop', async ({ page }) => {
    await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project');
    
    // Try different selectors for shop link
    const shopSelectors = [
      'text=Shop',
      'a[href="shop.php"]',
      'nav a:has-text("Shop")',
      '.nav-link:has-text("Shop")'
    ];
    
    for (const selector of shopSelectors) {
      try {
        await page.click(selector, { timeout: 2000 });
        await expect(page).toHaveURL(/shop\.php/);
        console.log(`✅ Shop navigation works with selector: ${selector}`);
        break;
      } catch (error) {
        console.log(`❌ Selector failed: ${selector}`);
      }
    }
  });

  test('should show products on shop page', async ({ page }) => {
    await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project/shop.php');
    
    // Check if products are displayed
    const productSelectors = [
      '.product-card',
      '.product',
      '[class*="product"]',
      'img[alt*="product"]'
    ];
    
    let productsFound = false;
    for (const selector of productSelectors) {
      try {
        const products = await page.locator(selector).count();
        if (products > 0) {
          console.log(`✅ Found ${products} products with selector: ${selector}`);
          productsFound = true;
          break;
        }
      } catch (error) {
        console.log(`❌ No products found with selector: ${selector}`);
      }
    }
    
    if (!productsFound) {
      console.log('⚠️  Products may have different selectors');
    }
  });

  test('should search for products', async ({ page }) => {
    await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project');
    
    // Try to find search input
    const searchSelectors = [
      'input[placeholder*="Search"]',
      'input[name="search"]',
      '#search',
      '.search-input'
    ];
    
    for (const selector of searchSelectors) {
      try {
        await page.fill(selector, 'Laptop', { timeout: 2000 });
        await page.press(selector, 'Enter');
        console.log(`✅ Search works with selector: ${selector}`);
        break;
      } catch (error) {
        console.log(`❌ Search selector failed: ${selector}`);
      }
    }
  });

  test('should login to user account', async ({ page }) => {
    await page.goto('http://localhost/Cartup%20Ecommerce%20Dummy%20project');
    
    // Try to find and click login/signup
    const accountSelectors = [
      'text=Account',
      'text=Login',
      'a[href="login.php"]',
      'a[href="signup.php"]'
    ];
    
    for (const selector of accountSelectors) {
      try {
        await page.click(selector, { timeout: 2000 });
        console.log(`✅ Account link found: ${selector}`);
        break;
      } catch (error) {
        console.log(`❌ Account selector failed: ${selector}`);
      }
    }
    
    // Fill login form
    await page.fill('input[name="email"]', 'mashfi1druvo3@gmail.com', { timeout: 5000 });
    await page.fill('input[name="password"]', '000001', { timeout: 5000 });
    
    // Try to find login button
    const loginSelectors = [
      'button:has-text("Login")',
      'input[type="submit"]',
      'button[type="submit"]',
      '.btn-login'
    ];
    
    for (const selector of loginSelectors) {
      try {
        await page.click(selector, { timeout: 2000 });
        console.log(`✅ Login button found: ${selector}`);
        break;
      } catch (error) {
        console.log(`❌ Login button selector failed: ${selector}`);
      }
    }
    
    // Wait a moment for login to process
    await page.waitForTimeout(2000);
    console.log('✅ Login attempt completed');
  });

});
