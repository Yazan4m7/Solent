async (page) => {
    await page.goto('http://solent.test/new-case');
    await page.locator('#addJobBtn').click();
    await page.locator('#addJobBtn').click();
    await page.waitForFunction(()=>!window.jQuery('.cc-job-block').is(':animated'));
    const results=[];
    for(const width of [360,390,430,768,1024,1199,1440,1500,1600,1920]) {
        await page.setViewportSize({width,height:1000});
        await page.waitForTimeout(350);
        results.push(await page.evaluate(()=>({width:innerWidth,overflow:document.documentElement.scrollWidth>innerWidth+1,rows:[...document.querySelectorAll('.cc-job-block')].map(e=>{
            const r=e.getBoundingClientRect(),b=e.querySelector('.cc-delete-job'),s=b.getBoundingClientRect();
            return {contained:s.left>=r.left&&s.right<=r.right&&s.top>=r.top&&s.bottom<=r.bottom,buttonWidth:s.width,buttonHeight:s.height,grid:getComputedStyle(e).gridTemplateColumns,overlapsFields:[...e.querySelectorAll(':scope > .cc-job-field')].some(f=>{const t=f.getBoundingClientRect();return s.left<t.right&&s.right>t.left&&s.top<t.bottom&&s.bottom>t.top})};
        })})));
        if([390,1500].includes(width)){
            await page.locator('.cc-job-block').first().screenshot({path:`output/playwright/delete-job-${width}.png`,animations:'disabled'});
        }
    }
    const before=await page.locator('.cc-job-block').count();
    await page.locator('.cc-delete-job').last().click();
    await page.waitForFunction(()=>document.querySelectorAll('.cc-job-block').length===2);
    return {results,deleteUnsavedRow:{before,after:await page.locator('.cc-job-block').count()}};
}
