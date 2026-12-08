async (page) => {
    if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local verification only');
    await page.goto('http://solent.test/home?ui_locale=en');
    const results = [];
    for (const [name, route] of [['home', '/home'], ['deliveries', '/delivery-schedule'], ['doctors', '/doctors/index'], ['monitor', '/cases-monitor'], ['classic', '/operations-dashboard?view=classic'], ['operations', '/operations-dashboard'], ['new-case', '/new-case']]) {
        const response = await page.goto('http://solent.test' + route);
        await page.setViewportSize({ width: 1440, height: 1000 });
        if (await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
        await page.screenshot({ path: `output/playwright/ui-after-${name}-1440.png`, animations: 'disabled' });
        results.push({ name, status: response.status(), ...await page.evaluate(() => {
            const style = selector => { const el = document.querySelector(selector); if (!el) return null; const s = getComputedStyle(el); return { text: el.textContent.trim().slice(0, 32), color: s.color, background: s.backgroundColor, height: Math.round(el.getBoundingClientRect().height) }; };
            return { lang: document.documentElement.lang, overflow: document.documentElement.scrollWidth > innerWidth + 1,
                stage: style('.stageSidebar button:not([aria-selected=true])'), monitorHeading: style('.case-monitor-title'),
                doctorControl: style('div.bootstrap-select'), doctorButton: style('div.bootstrap-select > button'),
                nestedControls: document.querySelectorAll('.bootstrap-select .bootstrap-select').length,
                dateWidth: document.querySelector('#deliveryFrom')?.getBoundingClientRect().width,
                sample: { on: document.querySelector('.solent-dash-switch')?.getAttribute('aria-checked'), disabled: document.querySelector('.solent-dash-switch')?.disabled },
                ai: !!document.querySelector('.sidebar a[aria-disabled=true] .solent-sidebar-icon-shell svg') && [...document.querySelectorAll('.sidebar a[aria-disabled=true]')].some(a => a.textContent.includes('AI Agent'))
            };
        }) });
    }
    for (const target of ['ar', 'en']) {
        await page.locator('.solent-sidebar-profile').click();
        await Promise.all([page.waitForURL(url => !url.searchParams.has('ui_locale')), page.locator('.solent-sidebar-account .solent-language-switcher').click()]);
        await page.waitForLoadState('domcontentloaded');
        results.push({ target, localeAfterClick: await page.locator('html').getAttribute('lang') });
        await page.reload();
        results.push({ target, localeAfterReload: await page.locator('html').getAttribute('lang') });
    }
    return results;
}
