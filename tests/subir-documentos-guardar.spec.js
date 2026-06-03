const path = require('path');
const { test, expect } = require('@playwright/test');

test('subir documentos permite avanzar y guardar un documento para QR486929', async ({ page }) => {
  test.setTimeout(120_000);

  let successMessage = '';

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
  await page.locator('select[name="opc"]').selectOption('12');
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'Buscar Unidad' })).toBeVisible();
  await page.locator('#pla').fill('QR486929');
  await page.locator('#pla').dispatchEvent('change');
  await page.locator('#pla').dispatchEvent('blur');

  await expect(page.locator('#ID_Unidad')).not.toHaveValue('');
  await page.locator('#documentos').selectOption(['4']);
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'Subir documentos' })).toBeVisible();
  await page.locator('#img_Mtto').setInputFiles(path.join(process.cwd(), 'img', 'tablaKP2.png'));
  await page.locator('#vig_Mtto').fill('2026-07-01');
  await page.locator('input[name="qr"]').fill('QR486929');

  page.once('dialog', async (dialog) => {
    successMessage = dialog.message();
    await dialog.accept();
  });

  await page.locator('input[type="submit"][value="Subir archivos"]').click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  expect(successMessage).toContain('Documentos cargados con exito');
});
