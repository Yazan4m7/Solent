/* Authenticated LOCAL read-only verification. Whitelisted presentation routes;
 * do not add GET mutation routes or submit business forms. */
async (page) => {
    if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local Solent only');
    const results = [];
    const screens = [
        ['dashboard', '/main-dashboard'], ['cases', '/cases'],
        ['new-case', '/new-case'], ['case-detail', '/view-case/15577/1'],
        ['edit-case', '/case/view-for-editing/15577'],
        ['repeat-case', '/cases/repeat/15577'], ['reject-case', '/cases/reject/15577'],
        ['modify-case', '/cases/modify/15577'], ['redo-case', '/cases/redo/15577'],
        ['operations', '/operations-dashboard'], ['classic-operations', '/operations-dashboard?view=classic'],
        ['deliveries', '/delivery-schedule'], ['voucher', '/voucher/view/case/15577'],
        ['clients', '/doctors/index'], ['new-client', '/dentists/new'],
        ['invoices', '/invoices'], ['new-invoice', '/create-invoice'],
        ['payments', '/payments/index'], ['collector-payments', '/payments-with-collectors'],
        ['receivable-payments', '/accountant/receivable-payments'],
        ['report-units', '/reports/num-of-units'], ['report-jobs', '/reports/job-types'],
        ['report-qc', '/reports/QC'], ['report-remakes', '/reports/repeats'],
        ['report-materials', '/reports/material'], ['report-implants', '/reports/implants'],
        ['users', '/users/index'], ['new-user', '/users/new'], ['edit-user', '/users/edit/53'],
        ['materials', '/materials'], ['new-material', '/material/new-view'],
        ['job-types', '/Job-type/index'], ['new-job-type', '/Job-type/new-view'],
        ['tags', '/tags/index'], ['new-tag', '/tags/new-view'],
        ['implants', '/implants/index'], ['new-implant', '/implants/new-view'],
        ['fail-causes', '/f-cause/index'], ['new-fail-cause', '/f-cause/new-view'],
        ['settings', '/sys/config'], ['mobile-stats', '/mobile-access-stats'],
        ['rejected-cases', '/cases/rejected-cases'], ['deleted-cases', '/cases/trashed-cases'],
        ['monitor', '/cases-monitor'], ['design-board', '/design/2'],
        ['milling-board', '/milling/2'], ['printing-board', '/3d-printing/2'],
        ['sintering-board', '/Sintering/2'], ['pressing-board', '/Pressing/2'],
        ['finishing-board', '/finishing/2'], ['qc-board', '/QC/2'], ['delivery-board', '/Delivery/2'],
        ['statement', '/clients/statement/8'], ['edit-client', '/doctors/edit/8'],
        ['inventory-placeholder', '/welcome-screen'],
    ];
    for (const [screen, route] of screens) {
        const response = await page.goto(`http://solent.test${route}`);
        const status = response.status();
        if (status !== 200 || page.url().includes('/login')) {
            results.push({ screen, status, url: page.url(), verified: false });
            continue;
        }
        // Use the development toolbar's normal close action to avoid obscuring
        // content or modal footers. Application styles and DOM remain unchanged.
        if (await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
        for (const width of [360, 390, 430, 768, 1440]) {
            await page.setViewportSize({ width, height: width === 1440 ? 1000 : 844 });
            await page.screenshot({ animations: 'disabled', ...([390, 1440].includes(width) ? { path: `output/playwright/full-${screen}-${width}.png` } : {}) });
            const geometry = await page.evaluate(() => ({
                width: innerWidth, documentWidth: document.documentElement.scrollWidth,
                theme: document.body.classList.contains('solent-theme'),
                scopes: document.body.dataset.themeScreens,
                stylesheets: [...document.querySelectorAll('link[rel="stylesheet"]')].map(el => new URL(el.href).pathname),
                tables: document.querySelectorAll('.dataTables_wrapper').length,
                mobileInputs: [...document.querySelectorAll('input.form-control:not([type=hidden]),select.form-control')]
                    .filter(el => el.getBoundingClientRect().height > 0)
                    .map(el => ({ id: el.id, height: el.getBoundingClientRect().height, font: parseFloat(getComputedStyle(el).fontSize) })),
            }));
            results.push({ screen, status, ...geometry, overflow: geometry.documentWidth > width + 1 });
        }
        console.log('SOLENT_SCREEN ' + screen);
    }
    return results;
}
