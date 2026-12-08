async (page) => {
    if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local verification only');
    const results = [];
    for (const [name, route] of [['home', '/home'], ['deliveries', '/delivery-schedule'], ['doctors', '/doctors/index'], ['monitor', '/cases-monitor'], ['classic', '/operations-dashboard?view=classic'], ['operations', '/operations-dashboard']]) {
        const response = await page.goto('http://solent.test' + route);
        await page.setViewportSize({ width: 1440, height: 1000 });
        if (await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
        await page.screenshot({ path: `output/playwright/ui-before-${name}.png`, animations: 'disabled' });
        results.push({ name, status: response.status(), ...await page.evaluate(() => {
            const style = selector => { const el = document.querySelector(selector); if (!el) return null; const s = getComputedStyle(el); return { text: el.textContent.trim().slice(0, 90), color: s.color, background: s.backgroundColor, display: s.display, height: el.getBoundingClientRect().height }; };
            return { lang: document.documentElement.lang, width: innerWidth, scrollWidth: document.documentElement.scrollWidth, scopes: document.body.dataset.themeScreens,
                stage: style('.stageSidebar button:not([aria-selected=true])'), monitorHeading: style('.portlet-heading'),
                doctorSelect: document.querySelector('#doctor-filter')?.outerHTML,
                doctorParent: document.querySelector('#doctor-filter')?.parentElement.outerHTML.slice(0, 1300),
                selectCount: document.querySelectorAll('.bootstrap-select .bootstrap-select').length,
                filter: style('.delivery-filter-card'), map: style('.solent-dash-customer-panel'),
                language: document.querySelector('.solent-sidebar-account .solent-language-switcher')?.outerHTML,
                preview: document.querySelector('.solent-dash-sample-toggle')?.outerHTML.slice(0, 1300)
            };
        }) });
    }
    await page.locator('.solent-sidebar-profile').click();
    const before = await page.locator('html').getAttribute('lang');
    await page.locator('.solent-sidebar-account .solent-language-switcher').click();
    results.push({ languageBefore: before, languageAfter: await page.locator('html').getAttribute('lang'), url: page.url(), cookies: (await page.context().cookies()).filter(c => c.name === 'ui_locale').map(c => ({ name: c.name, value: c.value, domain: c.domain })) });
    return results;
}
