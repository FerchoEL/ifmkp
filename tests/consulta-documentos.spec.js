const { test, expect } = require('@playwright/test');

test('consultar documentos responde cuando se busca una unidad sin documentos cargados', async ({ page }) => {
  test.setTimeout(120_000);

  await page.goto('/');
  await page.locator('input[name="user"]').fill('cet');
  await page.locator('input[name="password"]').fill('cet2018');

  page.once('dialog', async (dialog) => {
    await dialog.accept();
  });

  await page.getByRole('button', { name: 'Ingresar' }).click();
  await page.waitForURL(/ubicacion\.php/);

  await page.locator('select[name="ubicacion"]').selectOption({ label: 'Morelia' });
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  await page.locator('select[name="opc"]').selectOption('13');
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'Consultar documentos' })).toBeVisible();
  await page.locator('#pla').fill('QR486929');
  await page.locator('#pla').dispatchEvent('change');
  await page.locator('#pla').dispatchEvent('blur');

  await expect(page.locator('#ID_Unidad')).not.toHaveValue('');
  await expect(page.locator('#pla')).toHaveValue('PW486929');
  await expect(page.locator('#qrt')).toHaveValue('QR486929');
  await expect(page.locator('.alert-warning')).toContainText('no tiene documentos cargados');
});
