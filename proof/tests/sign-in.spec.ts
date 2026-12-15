import { expect, test } from '@playwright/test';

test('GitHub sign-in reaches Mockatoo', async ({ page }) => {
  await page.goto('/');
  await page.getByRole('link', { name: /Sign in with GitHub/i }).click();
  await expect(page).toHaveURL(/app\.mockatoo\.globalunderdog\.com\/(login|github\/login\/oauth\/authorize)/);
  await expect(page.getByLabel('Email', { exact: true })).toBeVisible();
});

test('GitHub sign-in completes through Mockatoo', async ({ page }) => {
  const email = process.env.MOCKATOO_TEST_EMAIL;
  const password = process.env.MOCKATOO_TEST_PASSWORD;
  test.skip(!email || !password, 'MOCKATOO_TEST_EMAIL and MOCKATOO_TEST_PASSWORD are not set');

  await page.goto('/');
  await page.getByRole('link', { name: /Sign in with GitHub/i }).click();
  await page.getByLabel('Email', { exact: true }).fill(email!);
  await page.getByLabel('Password', { exact: true }).fill(password!);
  await page.getByRole('button', { name: 'Log in with password' }).click();
  await page.getByRole('button', { name: 'Authorize', exact: true }).click();
  await expect(page).toHaveURL(/\/oauth\/callback\/github/);
});
