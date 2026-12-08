/* Whitelisted, local read-only interactions. No business form submissions. */
async (page) => {
    const checks=[];
    const fit=async(selector,width)=>{
        // Settle finite opening transitions before checking the final geometry.
        await page.screenshot({animations:'disabled'});
        const box=await page.locator(selector).boundingBox();
        if(!box || box.x < -1 || box.x+box.width > width+1 || box.y < -1 || box.y+box.height > 845) throw new Error(selector+' outside viewport: '+JSON.stringify(box));
        if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth+1))throw new Error('Document overflow');
        return box;
    };
    await page.goto('http://solent.test/reports/QC');
    if(await page.locator('.phpdebugbar-close-btn').isVisible())await page.locator('.phpdebugbar-close-btn').click();
    for(const width of [360,390,430,1440]){
        await page.setViewportSize({width,height:844});
        await page.locator('.dateRange').click();
        await page.locator('.rangePicker.show').waitFor();
        const preset=await fit('.rangePicker.show > .wrap',width);
        await page.locator('.rangePicker.show button[value="custom"]').click();
        const custom=await fit('.rangePicker.show > .wrap',width);
        await page.locator('.rangePicker.show .cancel').click();
        await page.locator('.rangePicker').waitFor({state:'hidden'});
        checks.push({check:'date-range-presets-custom-cancel',width,preset,custom});
    }
    await page.goto('http://solent.test/operations-dashboard');
    for(const width of [360,390,430,1440]){
        await page.setViewportSize({width,height:844});
        await page.locator('[data-pc-open-details]:visible').first().click();
        if(width<920)await page.locator('[data-pc-detail-close]:visible').waitFor();
        else await page.locator('[data-pc-detail-content] h2').waitFor();
        const box=await fit('[data-pc-detail-panel]',width);
        await page.screenshot({animations:'disabled',path:`output/playwright/full-production-details-${width}.png`});
        if(width<920){
            await page.locator('[data-pc-detail-close]:visible').click();
            await page.locator('[data-pc-detail-panel][inert]').waitFor({state:'attached'});
        }
        checks.push({check:'production-details-open-fit-close',width,box});
    }
    await page.locator('[data-pc-search]').fill('no-matching-case-for-layout-check');
    await page.locator('[data-pc-empty]:visible').waitFor();
    await page.locator('[data-pc-search]').fill('');
    checks.push({check:'production-search-empty-recovery',passed:true});
    await page.goto('http://solent.test/material/new-view');
    await page.setViewportSize({width:390,height:844});
    const toggle=page.locator('#count_as_unit');
    const before=await toggle.isChecked();
    await page.locator('label.material-toggle').click();
    if(await toggle.isChecked()===before)throw new Error('Material switch');
    const colors=await page.locator('.material-toggle-track').evaluate(el=>({track:getComputedStyle(el).backgroundColor,knob:getComputedStyle(el,'::before').backgroundColor}));
    if(colors.track===colors.knob)throw new Error('Material switch contrast');
    await page.locator('label.material-toggle').click();
    checks.push({check:'material-switch-state-contrast',colors});
    return checks;
}
