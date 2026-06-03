const path = require('path');
const { test, expect } = require('@playwright/test');

test('comprobar datos permite guardar cambios para la unidad QR486929', async ({ page }) => {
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
  await page.locator('select[name="opc"]').selectOption('11');
  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'COMPROBACIÓN DE DATOS' })).toBeVisible();
  await page.locator('input[name="placa"]').fill('PW486929');
  await page.locator('input[name="placa"]').dispatchEvent('change');
  await page.waitForLoadState('networkidle');
  await page.locator('input[type="submit"][value="Guardar y Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'CARACTERISTICAS DEL COMPONENTE' })).toBeVisible();
  await page.locator('input[type="submit"][value="Guardar y Continuar"]').click();

  await expect(page.getByRole('heading', { name: 'FINALIZAR MODIFICACIÓN' })).toBeVisible();
  await page.locator('input[name="qr"]').fill('QR486929');
  await page.locator('input[name="foto"]').setInputFiles(path.join(process.cwd(), 'img', 'tablaKP2.png'));

  page.once('dialog', async (dialog) => {
    successMessage = dialog.message();
    await dialog.accept();
  });

  await page.locator('input[type="submit"][value="Guardar y Finalizar"]').click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  expect(successMessage).toContain('Unidad actualizada con exito');
});
