const { test, expect } = require('@playwright/test');

test('cet puede iniciar sesion, elegir ubicacion y ver el menu principal', async ({ page }) => {
  await page.goto('/');

  await expect(page.getByRole('heading', { name: 'e-IFM' })).toBeVisible();

  await page.locator('input[name="user"]').fill('cet');
  await page.locator('input[name="password"]').fill('cet2018');

  page.once('dialog', async (dialog) => {
    expect(dialog.message()).toContain('Bienvenido CET');
    await dialog.accept();
  });

  await page.getByRole('button', { name: 'Ingresar' }).click();

  await page.waitForURL(/ubicacion\.php/);
  await expect(page.getByRole('heading', { name: 'UBICACIÓN:' })).toBeVisible();

  const ubicacion = page.locator('select[name="ubicacion"]');
  await ubicacion.selectOption({ label: 'Morelia' });
  await page.getByRole('button', { name: 'Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  await expect(page.locator('input[name="user"]')).toHaveValue('cet');
  await expect(page.locator('input[name="ubicacion"]')).toHaveValue('Morelia');

  const opciones = page.locator('select[name="opc"] option');
  await expect(opciones).toContainText([
    'Registro Unidad',
    'Consulta Rápida de Componente',
    'Verificación Unidad Completa',
    'Unidades Motrices Modificadas',
    'Edición Datos Registro',
    'Cambio de Contraseña',
    'Comprobar datos de registro',
    'Subir fotografía de documentos',
    'Consultar documentos',
    'Reportes',
  ]);
});
