async (page) => {
    const results=[], errors=[];
    page.on('pageerror', e => errors.push(e.message));
    await page.goto('http://solent.test/home?ui_locale=en');
    for (const [name, route] of [['home','/home'],['deliveries','/delivery-schedule'],['doctors','/doctors/index'],['monitor','/cases-monitor'],['classic','/operations-dashboard?view=classic'],['operations','/operations-dashboard'],['new-case','/new-case']]) {
        const response=await page.goto('http://solent.test'+route);
        for (const width of [360,390,430,768,1440]) {
            await page.setViewportSize({width,height:900});
            await page.waitForTimeout(160);
            if (await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
            const metrics=await page.evaluate(()=>({overflow:document.documentElement.scrollWidth>innerWidth+1,
                emptyMonitorHeader:document.querySelector('.dataTables_scrollBody thead')?.getBoundingClientRect().height,
                stageLabel:[...document.querySelectorAll('.stageSidebar button')].slice(0,2).map(e=>({text:e.textContent.trim().slice(0,32),color:getComputedStyle(e).color,bg:getComputedStyle(e).backgroundColor})),
                dateWidth:document.querySelector('#deliveryFrom')?.getBoundingClientRect().width,
                sample:document.querySelector('.solent-dash-switch')?.disabled,
                primaryButtons:[...document.querySelectorAll('.delivery-hero .btn,.clients-filter-card .btn')].filter(e=>e.getBoundingClientRect().width).map(e=>Math.round(e.getBoundingClientRect().height))
            }));
            results.push({name,width,status:response.status(),...metrics});
            if([390,1440].includes(width)) await page.screenshot({path:`output/playwright/ui-final-${name}-${width}.png`,animations:'disabled'});
        }
    }
    return {results,errors};
}
