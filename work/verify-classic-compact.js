async (page) => {
    const results=[];
    for(const locale of ['en','ar']){
        await page.goto(`http://solent.test/operations-dashboard?view=classic&ui_locale=${locale}`);
        for(const width of [360,390,430,1440]){
            await page.setViewportSize({width,height:900});
            await page.waitForTimeout(250);
            results.push(await page.evaluate(()=>{
                const grid=document.querySelector('.stageSidebar');
                return {locale:document.documentElement.lang,width:innerWidth,gridHeight:Math.round(grid.getBoundingClientRect().height),cardHeights:[...grid.querySelectorAll(':scope > button')].map(e=>Math.round(e.getBoundingClientRect().height)),badgeFont:getComputedStyle(grid.querySelector('.badge')).fontSize,overflow:document.documentElement.scrollWidth>innerWidth+1};
            }));
            if(width===390) await page.locator('.stageSidebar').screenshot({path:`output/playwright/classic-compact-${locale}.png`,animations:'disabled'});
        }
    }
    await page.setViewportSize({width:390,height:900});
    const button=page.locator('.stageSidebar > button').nth(1);
    await button.click();
    const switchingWorks=await button.getAttribute('aria-selected')==='true';
    return {results,switchingWorks};
}
