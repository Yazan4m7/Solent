/* Run against the synthetic Blade fixtures, never a production data crawler:
   Set SOLENT_PREVIEW_DIR=output/playwright/fixtures before rendering.
   php work/render-mobile-previews.php
   php -S 127.0.0.1:8001 -t output/playwright/fixtures
   playwright-cli -s=solent-theme open http://127.0.0.1:8001/cases.html
   playwright-cli -s=solent-theme run-code --filename work/verify-solent-theme.js
   Screenshots are written to the pre-created output/playwright directory.
   This proves layout and local plugins, not authenticated persistence. */
async (page) => {
    const results = [];
    for (const screen of ['login', 'platform-login']) {
        await page.goto(`http://127.0.0.1:8001/${screen}.html`);
        for (const width of [360, 390, 430, 768, 1440]) {
            await page.setViewportSize({ width, height: width === 1440 ? 1000 : 844 });
            await page.screenshot({ animations: 'disabled', ...([390, 1440].includes(width) ? { path: `output/playwright/theme-${screen}-${width}.png` } : {}) });
            const geometry = await page.evaluate(() => ({
                width: innerWidth, documentWidth: document.documentElement.scrollWidth,
                inputs: [...document.querySelectorAll('input[type="text"], input[type="password"]')].map(el => ({ height: el.getBoundingClientRect().height, fontSize: parseFloat(getComputedStyle(el).fontSize) })),
            }));
            if (geometry.documentWidth > width + 1) throw new Error(`${screen}@${width}: document overflow`);
            if (width < 992 && geometry.inputs.some(input => input.height < 44 || input.fontSize < 16)) throw new Error(`${screen}@${width}: mobile input size`);
            results.push({ screen, ...geometry });
        }
    }
    for (const screen of ['cases', 'invoices', 'deliveries', 'operations', 'dashboard']) {
        await page.goto(`http://127.0.0.1:8001/${screen}.html`);
        if (screen !== 'dashboard') await page.locator('.dataTables_wrapper').first().waitFor();
        for (const width of [360, 390, 430, 768, 1440]) {
            await page.setViewportSize({ width, height: width === 1440 ? 1000 : 844 });
            // Finish finite vendor shell transitions before measuring or capturing.
            await page.screenshot({ animations: 'disabled', ...([390, 1440].includes(width) ? { path: `output/playwright/theme-${screen}-${width}.png` } : {}) });
            const geometry = await page.evaluate(() => ({
                width: innerWidth,
                documentWidth: document.documentElement.scrollWidth,
                panelLeft: document.querySelector('.main-panel').getBoundingClientRect().left,
                sidebarScrollHeight: document.querySelector('.sidebar-wrapper').clientHeight,
                tables: [...document.querySelectorAll('.solent-table-scroll')].map(el => ({ width: el.clientWidth, scrollWidth: el.scrollWidth })),
            }));
            if (geometry.documentWidth > width + 1) throw new Error(`${screen}@${width}: document overflow ${geometry.documentWidth}`);
            if (width >= 992 && geometry.panelLeft < 279) throw new Error(`${screen}@${width}: content overlaps sidebar`);
            if (geometry.sidebarScrollHeight < 500) throw new Error(`${screen}@${width}: sidebar scroll region clipped`);
            results.push({ screen, ...geometry });
        }
    }
    await page.goto('http://127.0.0.1:8001/cases.html');
    await page.setViewportSize({ width: 390, height: 844 });
    await page.getByRole('combobox', { name: 'Show entries', exact: true }).selectOption('10');
    if (!(await page.locator('.dataTables_info').innerText()).includes('1 to 10 of 30')) throw new Error('Page size did not update');
    await page.getByRole('searchbox', { name: 'Search:', exact: true }).fill('1007');
    await page.locator('.dataTables_info').filter({ hasText: 'filtered from 30 total' }).waitFor();
    if ((await page.locator('tbody tr').count()) !== 1) throw new Error('Search did not filter to one row');
    await page.getByRole('searchbox', { name: 'Search:', exact: true }).fill('');
    await page.locator('.dataTables_info').filter({ hasText: '1 to 10 of 30' }).waitFor();
    await page.locator('#casesTable_next').click();
    if (!(await page.locator('.dataTables_info').innerText()).includes('11 to 20 of 30')) throw new Error('Pagination did not update');
    await page.getByRole('button', { name: 'Columns', exact: true }).click();
    await page.locator('.cases-columns-menu').waitFor({ state: 'visible' });
    const menu = await page.locator('.cases-columns-menu').boundingBox();
    if (!menu || menu.x < 0 || menu.x + menu.width > 391) throw new Error('Column menu outside viewport');
    await page.getByRole('button', { name: 'Columns', exact: true }).click();
    await page.getByRole('button', { name: 'Open menu', exact: true }).click();
    await page.locator('html.nav-open').waitFor();
    await page.screenshot({ animations: 'disabled', path: 'output/playwright/theme-drawer-390.png' });
    await page.locator('.solent-sidebar-close').click();
    await page.locator('html:not(.nav-open)').waitFor();
    console.log(JSON.stringify({ fixtures: results, pluginChecks: ['length', 'search', 'pagination', 'column-menu', 'drawer-open-close'], authenticated: false }, null, 2));
}
