import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
  testDir: './tests',
  fullyParallel: true,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  workers: process.env.CI ? 1 : undefined,
  reporter: 'html',
  use: [
    {
      name: 'chromium',
      launchOptions: {
        headless: false, // Set to true for CI/CD
        slowMo: 100, // Slow down for visibility
      },
    },
    {
      trace: 'on-first-retry',
    },
    {
      screenshot: 'only-on-failure',
    },
    {
      video: 'retain-on-failure',
    },
  ],
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],
  webServer: {
    command: 'php -S localhost:8080 -t .',
    port: 8080,
    reuseExistingServer: !process.env.CI,
  },
});
