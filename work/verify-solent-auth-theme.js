/* Requires an already authenticated local solent.test Playwright CLI session.
 * Visits only the explicit read-only screen routes below. Never submits forms,
 * changes sample mode, or updates business records. Credentials stay out of files.
 */
async (page) => {
    if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local Solent only');
    const results = [];
    const screens = [
        ['dashboard', '/main-dashboard'], ['cases', '/cases'],
        ['operations', '/operations-dashboard'], ['operations-classic', '/operations-dashboard?view=classic'],
        ['new-case', '/new-case'], ['deliveries', '/delivery-schedule'],
        ['clients', '/doctors/index'], ['invoices', '/invoices'],
        ['report-material', '/reports/material'],
    ];
    for (const [screen, route] of screens) {
        const response = await page.goto(`http://solent.test${route}`);
        const status = response.status();
        if (status !== 200 || page.url().includes('/login')) {
            results.push({ screen, status, url: page.url(), verified: false });
            continue;
        }
        await page.locator('body.solent-theme').waitFor();
        for (const width of [360, 390, 430, 768, 1440]) {
            await page.setViewportSize({ width, height: width === 1440 ? 1000 : 844 });
            await page.screenshot({ animations: 'disabled', ...([390, 1440].includes(width) ? { path: `output/playwright/auth-${screen}-${width}.png` } : {}) });
            const geometry = await page.evaluate(() => ({
                width: innerWidth, documentWidth: document.documentElement.scrollWidth,
                mainPanelLeft: document.querySelector('.main-panel')?.getBoundingClientRect().left,
                tables: [...document.querySelectorAll('.dataTables_wrapper')].map(el => ({
                    id: el.id, info: el.querySelector('.dataTables_info')?.textContent.trim(),
                    lengthVisible: !!el.querySelector('.dataTables_length')?.getBoundingClientRect().height,
                    searchVisible: !!el.querySelector('.dataTables_filter')?.getBoundingClientRect().height,
                })),
                smallInputs: [...document.querySelectorAll('input.form-control:not([type=hidden]), select.form-control')]
                    .filter(el => el.getBoundingClientRect().height > 0 && parseFloat(getComputedStyle(el).fontSize) < 16)
                    .map(el => ({ id: el.id, font: getComputedStyle(el).fontSize })),
            }));
            results.push({ screen, status, ...geometry, overflow: geometry.documentWidth > width + 1 });
        }
    }
    console.log('SOLENT_AUTH_MATRIX ' + JSON.stringify(results));
    return results;
}
