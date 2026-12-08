async (page) => {
    const checks = [];
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    for (const lang of ['ar', 'en']) {
        await page.goto('http://127.0.0.1:8767/output/playwright/partners-portal/dashboard-' + lang + '.html');
        await page.locator('#portal-dashboard[data-ready="true"]').waitFor();
        for (const width of [360, 390, 430, 768, 1440]) {
            await page.setViewportSize({width, height: 900});
            for (const tab of ['statement', 'cases', 'payments']) {
                await page.locator('[data-tab="' + tab + '"]').click();
                await page.waitForTimeout(400);
                if (await page.locator('[data-tab="' + tab + '"]').getAttribute('aria-selected') !== 'true') throw new Error('Tab selection');
                const dimensions = await page.evaluate(() => ({body: document.documentElement.scrollWidth, viewport: innerWidth}));
                if (dimensions.body > dimensions.viewport + 1) throw new Error('Overflow ' + lang + ' ' + width + ' ' + tab);
                if (tab === 'cases') {
                    const toggle = page.locator('[data-case-toggle]').first();
                    await toggle.click();
                    if (await toggle.getAttribute('aria-expanded') !== 'true') throw new Error('Case expand');
                    await page.waitForTimeout(100);
                    if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1)) throw new Error('Expanded overflow');
                    await page.screenshot({path: 'output/playwright/partners-portal/dashboard-' + lang + '-' + width + '.png', fullPage: true});
                    await toggle.click();
                    await page.locator('[data-case-filter="completed"]').click();
                    if (await page.locator('.case-card:not([hidden])').count() !== 1) throw new Error('Completed filter');
                    await page.locator('[data-case-filter="all"]').click();
                    await page.locator('[data-case-date-from]').fill('2099-01-01');
                    await page.locator('[data-case-date-apply]').click();
                    if (await page.locator('.case-card:not([hidden])').count() !== 0) throw new Error('Date filter');
                    await page.locator('[data-case-date-from]').fill('');
                    await page.locator('[data-case-date-apply]').click();
                }
                checks.push({lang, width, tab, overflow: false});
            }
        }
    }
    await page.goto('http://127.0.0.1:8767/output/playwright/partners-portal/login-en.html');
    for (const width of [360, 390, 430, 768, 1440]) {
        await page.setViewportSize({width, height: 844});
        const images = await page.locator('img').evaluateAll(imgs => imgs.every(img => img.complete && img.naturalWidth > 0));
        if (!images) throw new Error('Missing logo');
        if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1)) throw new Error('Login overflow');
        await page.screenshot({path: 'output/playwright/partners-portal/login-en-' + width + '.png', fullPage: true});
        checks.push({page: 'login', width, overflow: false});
    }
    if (errors.length) throw new Error(errors.join('; '));
    console.log(JSON.stringify({checks: checks.length, javascriptErrors: errors, passed: true}));
}
