async (page) => {
    const results=[];
    for(const [locale,width,height] of [['ar',1440,900],['ar',1440,650],['ar',390,844],['en',1440,900]]){
        await page.setViewportSize({width,height});
        await page.goto(`http://solent.test/new-case?ui_locale=${locale}`);
        if(width<992) await page.locator('.solent-mobile-sidebar-toggle').click();
        for(const id of ['sidebarReports','sidebarBilling','sidebarSettings']){
            const toggle=page.locator(`a[href="#${id}"]`);
            if(await toggle.getAttribute('aria-expanded')!=='true') await toggle.click();
            await page.locator(`#${id}.show`).waitFor();
        }
        await page.waitForTimeout(350);
        results.push(await page.evaluate(()=>{
            const rtl=document.documentElement.dir==='rtl';
            return {locale:document.documentElement.lang,width:innerWidth,height:innerHeight,overflow:document.documentElement.scrollWidth>innerWidth+1,accountGap:parseFloat(getComputedStyle(document.querySelector('.solent-sidebar-account')).paddingTop),profileVisible:document.querySelector('.solent-sidebar-profile').getBoundingClientRect().bottom<=innerHeight,markers:[...document.querySelectorAll('.solent-sidebar-submenu')].map(e=>{
                const a=e.querySelector('li > a, li > .solent-sidebar-disabled-link'),s=getComputedStyle(a,'::before'),rail=getComputedStyle(e,'::before'),r=e.getBoundingClientRect(),b=a.getBoundingClientRect();
                const railX=rtl?r.right-parseFloat(rail.right)-.5:r.left+parseFloat(rail.left)+.5;
                const dotX=rtl?b.right-parseFloat(s.right)-parseFloat(s.width)/2:b.left+parseFloat(s.left)+parseFloat(s.width)/2;
                return {distance:Math.round(Math.abs(railX-dotX)*10)/10,dotX:Math.round(dotX),railX:Math.round(railX)};
            })};
        }));
        await page.locator('.sidebar-wrapper').evaluate(e=>{e.scrollTop=e.scrollHeight});
        await page.locator('.sidebar').screenshot({path:`output/playwright/sidebar-markers-${locale}-${width}-${height}.png`,animations:'disabled'});
    }
    await page.goto('http://solent.test/home?ui_locale=en');
    return results;
}
