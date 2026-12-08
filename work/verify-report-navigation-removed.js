async (page) => {
    await page.goto('http://solent.test/home');
    const links=await page.locator('#sidebarReports a').evaluateAll(nodes=>nodes.map(n=>n.href));
    const results=[];
    for(const url of links){
        const response=await page.goto(url);
        results.push({path:new URL(url).pathname,status:response.status(),heading:await page.locator('.report-page-header h1').textContent(),headerSelector:await page.locator('.report-page-navigation').count(),sidebarLinks:await page.locator('#sidebarReports a').count()});
    }
    await page.setViewportSize({width:390,height:844});
    results.push({mobileOverflow:await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth+1)});
    return results;
}
