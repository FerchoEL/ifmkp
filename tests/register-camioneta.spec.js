const path = require('path');
const { test, expect } = require('@playwright/test');

test('registra una camioneta para PRUEBASISTEMAS', async ({ page }) => {
  test.setTimeout(120_000);

  const seed = Date.now().toString();
  const serie = `PW${seed.slice(-15)}`;
  const placa = `PW${seed.slice(-6)}`;
  const qr = `QR${seed.slice(-6)}`;
  const today = new Date();
  const plusDays = (days) => {
    const copy = new Date(today);
    copy.setDate(copy.getDate() + days);
    return copy.toISOString().slice(0, 10);
  };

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
  await page.getByRole('button', { name: 'Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  await page.locator('select[name="opc"]').selectOption('1');
  await page.getByRole('button', { name: 'Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'BUSCAR TRANSPORTISTA:' })).toBeVisible();
  await page.locator('input[name="idsap"]').fill('pruebasistemas');
  await page.locator('input[name="idsap"]').dispatchEvent('change');

  await page.getByRole('link', { name: 'Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'TIPO DE UNIDAD' })).toBeVisible();
  await expect(page.locator('body')).toContainText('PRUEBASISTEMAS');

  await page.locator('input[name="serie"]').fill(serie);
  await page.locator('input[name="serie"]').dispatchEvent('change');
  await page.waitForLoadState('networkidle');

  await expect(page.getByRole('heading', { name: 'TIPO DE UNIDAD' })).toBeVisible();
  await page.locator('select[name="o_serie"]').selectOption({ label: 'Factura' });
  await page.locator('select[name="configuracion"]').selectOption({ label: 'Camioneta' });
  await page.locator('select[name="tipo"]').selectOption({ label: 'Camioneta' });
  await page.locator('select[name="marca"]').selectOption({ label: 'FORD' });
  await page.locator('input[name="modelo"]').click();
  await page.locator('input[name="modelo"]').press('Control+A');
  await page.locator('input[name="modelo"]').fill('2024');
  await page.locator('input[name="placa"]').fill(placa);
  await page.locator('select[name="o_placa"]').selectOption({ label: 'Placa Física' });
  await page.locator('select[name="t_placa"]').selectOption({ label: 'N/A' });
  await page.locator('select[name="eje"]').selectOption('2');
  await page.locator('select[name="eje_dir"]').selectOption('1', { force: true });
  await page.locator('select[name="eje_arr1"]').selectOption('2', { force: true });
  await page.locator('select[name="eje_arr2"]').selectOption('1', { force: true });

  await page.getByRole('button', { name: 'Guardar y Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'CARACTERISTICAS DEL COMPONENTE' })).toBeVisible();
  await page.locator('select[name="traccion"]').selectOption('4x2');
  await page.locator('select[name="abs"]').selectOption('ABS');
  await page.locator('select[name="suspension"]').selectOption('Mecanica');
  await page.locator('select[name="cinta"]').selectOption('SI');

  await page.getByRole('button', { name: 'Guardar y Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'Finalizar Registro del Componente' })).toBeVisible();

  const sampleImage = path.join(process.cwd(), 'img', 'tablaKP2.png');
  await page.locator('input[name="foto"]').setInputFiles(sampleImage);
  await page.locator('input[name="vig_pol_seg"]').fill(plusDays(30));
  await page.locator('input[name="vig_Mtto"]').fill(plusDays(20));
  await page.locator('input[name="qr"]').fill(qr);

  page.once('dialog', async (dialog) => {
    successMessage = dialog.message();
    await dialog.accept();
  });

  await page.getByRole('button', { name: 'Guardar y Finalizar' }).click();

  await expect(page.getByRole('heading', { name: 'MENÚ PRINCIPAL' })).toBeVisible();
  expect(successMessage).toContain('Unidad registrada con exito');

  const folioMatch = successMessage.match(/Folio:\s*(\d+)/i);
  const folio = folioMatch ? folioMatch[1] : 'desconocido';

  console.log(`PLAYWRIGHT_REGISTRO serie=${serie} placa=${placa} qr=${qr} folio=${folio}`);
});
