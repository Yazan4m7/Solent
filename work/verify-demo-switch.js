async (page) => {
    await page.goto('http://solent.test/home?ui_locale=en');
    const read=async()=>page.evaluate(()=>({mode:document.querySelector('.solent-dash')?.dataset.dashboardSampleMode,disabled:document.querySelector('.solent-dash-switch')?.disabled,doctors:[...document.querySelectorAll('.solent-dash-kpi-card')].slice(0,3).map(e=>e.textContent.trim().replace(/\s+/g,' ')),errors:[...document.querySelectorAll('.alert-danger')].map(e=>e.textContent.trim())}));
    const results=[{step:'before',...await read()}];
    let response;
    await Promise.all([page.waitForNavigation({waitUntil:'domcontentloaded'}).then(r=>{response=r}),page.locator('.solent-dash-switch').click()]);
    results.push({step:'on',status:response?.status(),...await read()});
    if(await page.locator('.solent-dash-switch').count()) {
        await page.reload();
        results.push({step:'after-reload',...await read()});
        for(const route of ['/doctors/index','/cases-monitor','/operations-dashboard?view=classic','/reports/material']){
            const res=await page.goto('http://solent.test'+route);
            results.push({route,status:res.status(),previewNotice:await page.locator('.tenant-demo-banner').count()});
        }
        await page.goto('http://solent.test/home');
        await Promise.all([page.waitForNavigation({waitUntil:'domcontentloaded'}).then(r=>{response=r}),page.locator('.solent-dash-switch').click()]);
        results.push({step:'off',status:response?.status(),...await read()});
    }
    return results;
}
