async (page) => {
 const results=[];
 for(const [name,url] of [['invoice','/invoice/16179'],['payment-invoice','/clients/payment-invoice/8'],['statement-print','/clients/statement/8?print=1']]){
  const response=await page.goto('http://solent.test'+url);
  const scope=await page.locator('body').getAttribute('data-theme-screens');
  if(response.status()!==200 || !scope?.includes(name==='invoice'?'generic-invoice-view':name==='payment-invoice'?'generic-payment-invoice':'clients-clients-statement')){
   results.push({name,status:response.status(),url:page.url(),scope,verified:false});continue;
  }
  for(const width of [360,390,430,1440]){
   await page.setViewportSize({width,height:1000});
   await page.screenshot({animations:'disabled',...([390,1440].includes(width)?{path:`output/playwright/full-${name}-${width}.png`}:{})});
   const geometry=await page.evaluate(()=>({width:innerWidth,documentWidth:document.documentElement.scrollWidth}));
   results.push({name,status:response.status(),scope,...geometry,overflow:geometry.documentWidth>width+1});
  }
  await page.emulateMedia({media:'print'});
  const print=await page.evaluate(()=>({page:getComputedStyle(document.body).page,box:document.querySelector('.invoice-box,.statement-document')?.getBoundingClientRect().toJSON(),shellVisible:[...document.querySelectorAll('.sidebar,.solent-floating-topbar')].some(el=>getComputedStyle(el).display!=='none')}));
  results.push({name,print});
  await page.emulateMedia({media:'screen'});
 }
 return results;
}
