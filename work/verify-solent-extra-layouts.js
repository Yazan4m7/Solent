/* Synthetic role fixtures; this verifies presentation, not authentication. */
async (page) => {
    const results=[];
    for(const screen of ['login','platform-login','platform-tenants','platform-new-tenant','platform-tenant','platform-logo','platform-databases','portal-login','portal-dashboard','password-email','password-reset','status-maintenance','status-domain','status-tenant','status-demo']){
        const response=await page.goto(`http://127.0.0.1:8001/${screen}.html`);
        if(response.status()!==200)throw new Error(screen+' fixture missing');
        for(const width of [360,390,430,768,1440]){
            await page.setViewportSize({width,height:width===1440?1000:844});
            await page.screenshot({animations:'disabled',...([390,1440].includes(width)?{path:`output/playwright/fixture-${screen}-${width}.png`}:{})});
            const geometry=await page.evaluate(()=>({width:innerWidth,documentWidth:document.documentElement.scrollWidth}));
            results.push({screen,fixture:true,...geometry,overflow:geometry.documentWidth>width+1});
        }
    }
    return results;
}
