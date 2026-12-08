async (page) => {
    const result={modals:[],languages:[]};
    await page.goto('http://solent.test/home?ui_locale=en');
    for(const width of [360,1440]){
        await page.setViewportSize({width,height:900});
        await page.locator('[data-target="#solentJordanMapModal"]').click();
        await page.locator('#solentJordanMapModal.show').waitFor();
        await page.waitForTimeout(250);
        result.modals.push(await page.evaluate(()=>{
            const b=document.querySelector('.modal-backdrop.show'),d=document.querySelector('#solentJordanMapModal .modal-dialog'),r=d.getBoundingClientRect();
            return {name:'map',width:innerWidth,backdrop:getComputedStyle(b).backgroundColor,opacity:getComputedStyle(b).opacity,fits:r.left>=0&&r.right<=innerWidth,overflow:document.documentElement.scrollWidth>innerWidth+1};
        }));
        await page.screenshot({path:`output/playwright/ui-final-map-modal-${width}.png`,animations:'disabled'});
        await page.locator('#solentJordanMapModal button[data-dismiss="modal"]').first().click();
        await page.locator('#solentJordanMapModal').waitFor({state:'hidden'});
    }
    await page.goto('http://solent.test/operations-dashboard?view=classic');
    for(const width of [360,1440]){
        await page.setViewportSize({width,height:900});
        await page.locator('.clickable[onclick*="YSH_openSlidePanel"]:visible').first().click();
        await page.locator('.modal.show').waitFor();
        await page.waitForTimeout(250);
        result.modals.push(await page.evaluate(()=>{
            const b=document.querySelector('.modal-backdrop.show'),m=document.querySelector('.modal.show'),d=m.querySelector('.modal-dialog'),r=d.getBoundingClientRect();
            return {name:'case',width:innerWidth,backdrop:getComputedStyle(b).backgroundColor,opacity:getComputedStyle(b).opacity,fits:r.left>=0&&r.right<=innerWidth,overflow:document.documentElement.scrollWidth>innerWidth+1};
        }));
        await page.screenshot({path:`output/playwright/ui-final-case-modal-${width}.png`,animations:'disabled'});
        await page.locator('.modal.show button[data-dismiss="modal"]').first().click();
        await page.locator('.modal.show').waitFor({state:'hidden'});
    }
    await page.setViewportSize({width:1440,height:900});
    for(const target of ['ar','en','ar','en']){
        await page.locator('.solent-sidebar-profile').click();
        await Promise.all([page.waitForNavigation({waitUntil:'domcontentloaded'}),page.locator('.solent-sidebar-account .solent-language-switcher').click()]);
        await page.reload();
        result.languages.push({target,actual:await page.locator('html').getAttribute('lang'),view:new URL(page.url()).searchParams.get('view')});
    }
    await page.screenshot({path:'output/playwright/ui-final-classic-1440.png',animations:'disabled'});
    await page.goto('http://solent.test/doctors/index');
    await page.locator('.bootstrap-select > button').click();
    result.doctorDropdown={visibleMenus:await page.locator('.bootstrap-select .dropdown-menu.show').count(),nestedControls:await page.locator('.bootstrap-select .bootstrap-select').count(),search:await page.locator('.bs-searchbox input:visible').count()};
    await page.keyboard.press('Escape');
    result.alert=await page.evaluate(()=>{
        const e=document.createElement('div');e.className='alert alert-success';e.textContent='Case saved successfully';document.body.appendChild(e);const s=getComputedStyle(e);const out={color:s.color,background:s.backgroundColor,border:s.borderInlineStartWidth};e.remove();return out;
    });
    const context=await page.context().browser().newContext();
    const guest=await context.newPage();
    await guest.goto('http://solent.test/login');
    result.login={status:await guest.locator('input[type="password"]').count(),forgotPassword:await guest.locator('a[href*="password/reset"]').count()};
    await guest.screenshot({path:'output/playwright/ui-final-login-1440.png',animations:'disabled'});
    await context.close();
    return result;
}
