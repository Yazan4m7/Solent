async (page) => {
  const results = [];
  for (const locale of ['en', 'ar']) {
    await page.goto('http://127.0.0.1:8991/operations-dashboard?view=classic');
    await page.locator('.dataTables_wrapper').first().waitFor({state:'attached'});
    if (locale === 'ar') await page.evaluate(() => {
      document.documentElement.lang='ar'; document.documentElement.dir='rtl';
      const labels=['التصميم','الطباعة ثلاثية الأبعاد','التفريز','التلبيد','الكبس','الأعمال المعدنية','التشطيب','الجودة','التسليم'];
      document.querySelectorAll('.stageSidebar__name').forEach((e,i)=>e.textContent=labels[i]);
      document.querySelectorAll('.activeTabText').forEach(e=>e.textContent='نشطة');
      document.querySelectorAll('.waitingtabText').forEach(e=>e.textContent='انتظار');
    });
    for (const width of [360,390,430,576,768,915,1024,1440]) {
      await page.setViewportSize({width,height:900});
      await page.waitForTimeout(700);
      const result=await page.evaluate(() => {
        const grid=document.querySelector('.stageSidebar'), r=grid.getBoundingClientRect();
        const cards=[...grid.children], visible=e=>!!e.getBoundingClientRect().height;
        return {locale:document.documentElement.lang,width:innerWidth,overflow:document.documentElement.scrollWidth>innerWidth+1,
          stagesVisible:cards.every(e=>{const b=e.getBoundingClientRect();return b.left>=r.left && b.right<=r.right+1;}),
          stageOverflow:grid.scrollWidth>grid.clientWidth+1,
          contentFits:cards.every(e=>[...e.children].every(c=>{const a=e.getBoundingClientRect(),b=c.getBoundingClientRect();return b.left>=a.left-1&&b.right<=a.right+1&&b.top>=a.top&&b.bottom<=a.bottom+1;})),
          cardHeights:cards.map(e=>Math.round(e.getBoundingClientRect().height)),
          tabHeights:[...document.querySelectorAll('.innerBtn')].filter(visible).map(e=>e.getBoundingClientRect().height)};
      });
      results.push(result);
      if(result.overflow||!result.stagesVisible||result.stageOverflow||!result.contentFits||result.tabHeights.some(h=>h<44)) throw new Error(JSON.stringify(result));
      if([390,915,1440].includes(width)) await page.screenshot({path:`output/playwright/classic-fixed-${locale}-${width}.png`,animations:'disabled'});
    }
    await page.setViewportSize({width:390,height:900});
    await page.waitForTimeout(700);
    for(let i=0;i<9;i++) {
      const tab=page.locator('.stageSidebar > button').nth(i);
      await tab.click();
      if(await tab.getAttribute('aria-selected')!=='true') throw new Error('Stage switching failed');
      const panel=page.locator('[id="'+await tab.getAttribute('aria-controls')+'"]');
      if(!await panel.isVisible()) throw new Error('Stage panel hidden');
      for(const cls of ['innerActiveBtn','innerWaitingBtn']) {
        const inner=panel.locator('.'+cls); await inner.click();
        if(await inner.getAttribute('aria-selected')!=='true') throw new Error('Inner switching failed');
      }
    }
    await page.locator('.stageSidebar > button').first().click();
    const panel=page.locator('.macaw-aurora-tabs > [role=tabpanel]:visible');
    await panel.locator('.innerWaitingBtn').click();
    const table=panel.locator('.dataTables_wrapper:visible');
    const search=table.locator('input[type=search]');
    await search.fill('1001');
    if(await table.locator('tbody tr').count()!==1) throw new Error('Search failed');
    await search.fill('');
    await table.locator('.dataTables_length select').selectOption('25');
    if(await table.locator('tbody tr').count()!==25) throw new Error('Page length failed');
    await table.locator('.buttons-colvis').click();
    const menu=page.locator('.dt-button-collection:visible');
    await menu.waitFor();
    const box=await menu.boundingBox();
    if(box.x<0||box.x+box.width>391) throw new Error('Columns menu outside viewport');
    await page.keyboard.press('Escape');
    await search.fill('no matching synthetic row');
    await page.screenshot({path:`output/playwright/classic-fixed-empty-${locale}.png`,animations:'disabled'});
  }
  return {fixture:true,results,checks:['all stages','Active/Waiting','search','page length','Columns menu','empty table'],arabic:'RTL and long Arabic labels simulated on the synthetic Blade fixture'};
}
