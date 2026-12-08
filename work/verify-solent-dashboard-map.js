/* Local presentation check; no business mutations and no fixture authentication. */
async (page) => {
 if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local Solent only');
 const response = await page.goto('http://solent.test/main-dashboard');
 if(response.status() !== 200 || page.url().includes('/login')) throw new Error('Authenticated dashboard unavailable');
 if(await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
 const results=[];
 for(const width of [360,390,430,768,1440]){
  await page.setViewportSize({width,height:width===1440?1000:844});
  // Settle the shell's finite responsive transitions before reading geometry.
  await page.screenshot({animations:'disabled',...([390,1440].includes(width)?{path:`output/playwright/full-dashboard-${width}.png`}:{})});
  const state=await page.locator('[data-solent-jordan-map]').first().evaluate(el=>{
   const legend=getComputedStyle(el.querySelector('.solent-dash-jordan-gradient'));
   const loading=getComputedStyle(el.querySelector('[data-map-loading] span'));
   return {legend:legend.backgroundImage,loading:loading.backgroundImage,loadingVisible:!el.querySelector('[data-map-loading]').hidden,errorVisible:!el.querySelector('[data-map-error]').hidden,canvasVisible:!el.querySelector('[data-map-canvas]').hidden,paths:el.querySelectorAll('svg path').length,overflow:document.documentElement.scrollWidth>innerWidth+1};
  });
  if(!state.legend.startsWith('linear-gradient') || !state.legend.includes('26, 111, 168') || !state.loading.startsWith('linear-gradient') || state.overflow) throw new Error(JSON.stringify(state));
  results.push({width,...state});
 }
 return results;
}
