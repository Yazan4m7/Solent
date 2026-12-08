async (page) => {
    const results = [];
    await page.goto('http://solent.test/home?ui_locale=en');
    for (const target of ['ar', 'en']) {
        await page.locator('.solent-sidebar-profile').click();
        const link = page.locator('.solent-sidebar-account .solent-language-switcher');
        const href = new URL(await link.getAttribute('href')).searchParams.get('ui_locale');
        await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded' }), link.click()]);
        results.push({ target, href, actual: await page.locator('html').getAttribute('lang') });
        await page.reload();
        results.push({ afterReload: await page.locator('html').getAttribute('lang') });
    }
    results.push(await page.evaluate(() => {
        const selectors = ['.solent-dash-customer-panel','.solent-dash-client-panel','.solent-dash-map-stage','.solent-dash-customer-panel .solent-dash-jordan-map','.solent-dash-customer-panel .solent-dash-jordan-canvas','.solent-dash-customer-panel svg'];
        return Object.fromEntries(selectors.map(sel => { const e=document.querySelector(sel); if (!e) return [sel,null]; const b=e.getBoundingClientRect(),s=getComputedStyle(e); return [sel,{width:b.width,height:b.height,minWidth:s.minWidth,viewBox:e.getAttribute('viewBox'),overflow:s.overflow}]; }));
    }));
    await page.goto('http://solent.test/cases-monitor');
    results.push(await page.evaluate(() => {
        const e=document.querySelector('.dataTables_scrollBody thead tr'),t=e.querySelector('th');
        const matches = el => [...document.styleSheets].filter(s=>{try{return !!s.cssRules;}catch(_){return false;}}).flatMap(s=>[...s.cssRules]).filter(r=>r.selectorText && el.matches(r.selectorText) && /height|padding|line-height/.test(r.style.cssText)).map(r=>({selector:r.selectorText,css:r.style.cssText.slice(0,200)}));
        return {tr:{height:e.getBoundingClientRect().height,style:e.getAttribute('style'),rules:matches(e)},th:{height:t.getBoundingClientRect().height,style:t.getAttribute('style'),rules:matches(t)}};
    }));
    return results;
}
