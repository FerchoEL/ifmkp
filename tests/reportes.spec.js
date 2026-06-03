const { test, expect } = require('@playwright/test');

test('reportes permite abrir la pantalla y generar un reporte basico', async ({ page }) => {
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
  await page.locator('select[name="opc"]').selectOption('10');
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'REPORTES' })).toBeVisible();
  await page.locator('select[name="reporte"]').selectOption({ label: '1. Registros totales' });
  await page.locator('input[name="inicio"]').fill('2026-05-01');
  await page.locator('input[name="fin"]').fill('2026-06-01');

  const downloadPromise = page.waitForEvent('download');
  await page.locator('input[type="submit"][value="Descargar Reporte"]').click();
  const download = await downloadPromise;

  expect(download.suggestedFilename()).toMatch(/\.xlsx$/i);
});
