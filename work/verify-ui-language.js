async (page) => {
    const results = [];
    for (const locale of ['en', 'ar', 'en', 'ar']) {
        await page.goto('http://solent.test/home?ui_locale=' + locale);
        const link = page.locator('.solent-sidebar-account .solent-language-switcher');
        results.push({ requested: locale, actual: await page.locator('html').getAttribute('lang'), target: new URL(await link.getAttribute('href')).searchParams.get('ui_locale'), cookie: (await page.context().cookies()).filter(c => c.name === 'ui_locale').map(c => ({ domain: c.domain, path: c.path, encrypted: !['ar', 'en'].includes(c.value) })) });
        await page.reload();
        results.push({ afterReload: await page.locator('html').getAttribute('lang') });
    }
    return results;
}
