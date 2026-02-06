# Cartup eCommerce Automation Setup

## Prerequisites
- Node.js (v16 or higher)
- PHP development server

## Installation Steps

### 1. Install Dependencies
```bash
npm install
```

### 2. Start PHP Development Server
```bash
cd "c:\xampp\htdocs\Cartup Ecommerce Dummy project"
php -S localhost:8080 -t .
```

### 3. Run Tests

#### Run tests in headed mode (visible browser):
```bash
npm run test:headed
```

#### Run tests in headless mode (background):
```bash
npm run test
```

#### Run tests with debug info:
```bash
npm run test:debug
```

## Test Coverage

### User Homepage Tests:
- ✅ Homepage loading
- ✅ Featured products display
- ✅ Navigation to shop
- ✅ Product search
- ✅ Category filtering
- ✅ Add to cart
- ✅ Complete user flow

### Admin Portal Tests:
- ✅ Admin login
- ✅ Add new product
- ✅ Edit existing product
- ✅ Category management
- ✅ Order management
- ✅ Update order status

### End-to-End Tests:
- ✅ Complete purchase flow
- ✅ User registration
- ✅ Cart management
- ✅ Checkout process

## Configuration

### Test Data
- **User**: user@cartup.com / password123
- **Admin**: admin@cartup.com / admin123
- **Base URL**: http://localhost/Cartup%20Ecommerce%20Dummy%20project
- **Admin URL**: http://localhost/Cartup%20Ecommerce%20Dummy%20project/admin

### Customization
Edit `tests/ecommerce.spec.js` to:
- Modify test data
- Add new test cases
- Change selectors
- Update assertions

## Reports
Test results are saved in:
- HTML report: `playwright-report/index.html`
- Screenshots: `playwright-report/`
- Videos: `playwright-report/`


## command in Powershell:
npm.cmd -v
npm.cmd install
npx.cmd playwright install
npx.cmd playwright test --browser=chromium
npx.cmd playwright test --headed

npx.cmd playwright test --headless
