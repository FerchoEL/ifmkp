const { test, expect } = require('@playwright/test');

test('verifica la camioneta QR486929 en Sacos', async ({ page, context }) => {
  test.setTimeout(180_000);

  await context.grantPermissions(['geolocation']);
  await context.setGeolocation({ latitude: 25.6866, longitude: -100.3161 });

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
  await page.locator('select[name="opc"]').selectOption('2');
  await page.getByRole('button', { name: 'Continuar' }).click();

  await expect(page.getByRole('heading', { name: 'VERIFICACIÓN' })).toBeVisible();
  await page.locator('select[name="cadena"]').selectOption({ label: 'Sacos' });
  await page.locator('select[name="conf"]').selectOption({ label: 'Camioneta' });
  await page.locator('input[type="submit"][value="Guardar y Continuar"]').click();
  await page.waitForLoadState('networkidle');

  await page.locator('input[name="unidad[motriz]"]').fill('QR486929');
  await page.locator('input[name="operador"]').fill('Operador Prueba');
  await page.locator('input[type="submit"][value="Guardar y Continuar"]').click();

  await expect(page.getByRole('button', { name: 'Continuar' })).toBeVisible();

  const numericSelects = page.locator('select[id^="val_num"]');
  const selectCount = await numericSelects.count();

  for (let i = 0; i < selectCount; i++) {
    const select = numericSelects.nth(i);
    const options = await select.locator('option').evaluateAll((nodes) =>
      nodes.map((node) => ({
        value: node.value,
        text: node.textContent || '',
        disabled: node.disabled,
      })),
    );

    const preferred = options.find((option) => !option.disabled && option.value && option.text.includes('CUMPLE'));
    const fallback = options.find((option) => !option.disabled && option.value);
    const chosen = preferred || fallback;

    if (chosen) {
      await select.selectOption(chosen.value);
    }
  }

  const commentInputs = page.locator('input[id^="comentario"]');
  const commentCount = await commentInputs.count();
  for (let i = 0; i < commentCount; i++) {
    await commentInputs.nth(i).fill('Comentario de validacion automatica');
  }

  await page.locator('input[type="submit"][value="Continuar"]').click();

  await expect(page.locator('input[type="submit"][value="Guardar Verificacion"]')).toBeVisible();
  await page.locator('input[name="fecha_prox"]').fill('2026-06-30T12:00');
  await page.locator('input[type="submit"][value="Guardar Verificacion"]').click();

  await page.waitForTimeout(3000);
  console.log(`PLAYWRIGHT_VERIFY url=${page.url()}`);
});
