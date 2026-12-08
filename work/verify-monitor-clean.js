async (page) => {
    await page.goto('http://solent.test/cases-monitor');
    const results=[];
    for(const width of [390,1440]){
        await page.setViewportSize({width,height:1000});
        await page.waitForTimeout(250);
        results.push(await page.evaluate(()=>{
            const scroll=[...document.querySelectorAll('.dataTables_scrollBody')].find(e=>e.scrollHeight>e.clientHeight);
            const before=scroll.scrollTop;scroll.scrollTop=before+60;
            return {width:innerWidth,timestamp:document.querySelector('.lastRefresh b').textContent,visibleHeaders:[...document.querySelectorAll('.dataTables_scrollHead,.dataTables_scrollBody thead')].filter(e=>e.getBoundingClientRect().height>0).length,scrollbar:getComputedStyle(scroll).scrollbarWidth,pageScrollbar:getComputedStyle(document.documentElement).scrollbarWidth,scrollWorks:scroll.scrollTop>before,overflow:document.documentElement.scrollWidth>innerWidth+1,tables:window.jQuery.fn.dataTable.tables().length};
        }));
        await page.screenshot({path:`output/playwright/monitor-no-headers-${width}.png`,animations:'disabled'});
    }
    return results;
}
