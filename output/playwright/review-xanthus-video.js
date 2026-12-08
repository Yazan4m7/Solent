async (page) => {
    const video = page.locator('video').first();
    await video.evaluate(v => v.pause());
    for (const time of [0,15,30,45,60,75,90,105,120,135,150,165,174]) {
        await video.evaluate((v, time) => new Promise(resolve => {
            if (Math.abs(v.currentTime - time) < 0.1) {resolve(); return;}
            v.addEventListener('seeked', resolve, {once:true});
            v.currentTime = time;
        }), time);
        await video.screenshot({path: 'output/playwright/xanthus-video-' + time + '.png'});
    }
    return {duration: await video.evaluate(v => v.duration), frames:13};
}
