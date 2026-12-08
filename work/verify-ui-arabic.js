async (page) => {
    const results=[];
    await page.goto('http://solent.test/home?ui_locale=en');
    await page.setViewportSize({width:390,height:900});
    for(const target of ['ar','en']) {
        await page.locator('.solent-mobile-sidebar-toggle').click();
        await page.locator('.solent-sidebar-profile').click();
        await Promise.all([page.waitForNavigation({waitUntil:'domcontentloaded'}),page.locator('.solent-sidebar-account .solent-language-switcher').click()]);
        await page.reload();
        results.push({target,actual:await page.locator('html').getAttribute('lang')});
    }
    await page.goto('http://solent.test/operations-dashboard?view=classic&ui_locale=ar');
    for(const [name,path] of [['classic','/operations-dashboard?view=classic'],['deliveries','/delivery-schedule'],['doctors','/doctors/index']]) {
        await page.goto('http://solent.test'+path);
        results.push({name,...await page.evaluate(()=>({lang:document.documentElement.lang,dir:document.documentElement.dir,overflow:document.documentElement.scrollWidth>innerWidth+1}))});
        await page.screenshot({path:`output/playwright/ui-final-${name}-ar-390.png`,animations:'disabled'});
    }
    await page.goto('http://solent.test/home?ui_locale=en');
    return results;
}
