async (page) => {
    await page.setViewportSize({width:390,height:900});
    await page.goto('http://solent.test/operations-dashboard?view=classic');
    return await page.locator('.stageSidebar > button').first().evaluate(e=>[e,...e.children,...e.querySelectorAll('.badge,svg')].map(n=>({tag:n.tagName,cls:n.className?.baseVal??n.className,height:n.getBoundingClientRect().height,css:['height','minHeight','padding','margin','gap','fontSize','lineHeight','boxSizing'].map(k=>[k,getComputedStyle(n)[k]])})));
}
