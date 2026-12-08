async (page) => {
    const results=[];
    await page.setViewportSize({width:1440,height:900});
    for(const locale of ['ar','en']){
        await page.goto(`http://solent.test/home?ui_locale=${locale}`);
        const brand=await page.locator('.solent-sidebar-disabled-link .solent-sidebar-link-copy > span').evaluateAll(nodes=>nodes.filter(e=>e.textContent.includes('Robik')).map(e=>({text:e.textContent.trim(),transform:getComputedStyle(e).textTransform,dir:e.dir})));
        await page.goto('http://solent.test/cases-monitor');
        results.push({locale,brand,...await page.evaluate(()=>({padding:[...document.querySelectorAll('.case-monitor-card .dataTables_wrapper,.case-monitor-card .portlet-body')].map(e=>getComputedStyle(e).padding),notReady:[...document.querySelectorAll('.case-monitor-patient-column span')].map(e=>e.textContent.trim()).filter(Boolean),dictionary:window.SolentI18n?.messages?.['Not Ready']}))});
    }
    return results;
}
