async (page) => {
    const video = page.locator('video').first();
    await page.setViewportSize({width:1280,height:900});
    await video.evaluate(v => {v.pause(); Object.assign(v.style,{position:'fixed',top:'0px',left:'0px',width:'1184px',height:'716px',zIndex:'2147483647',objectFit:'contain'});});
    for (const time of [20,50,65,80,110,125,140,155]) {
        await video.evaluate((v, time) => new Promise(resolve => {v.addEventListener('seeked', resolve, {once:true}); v.currentTime=time;}), time);
        await video.screenshot({path:'output/playwright/xanthus-detail-'+time+'.png'});
    }
    return {frames:8};
}
