const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-visit-v2');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:3});
 await page.goto('file:///'+path.join(out,'solent-visit-a4-v2.html').replaceAll('\\','/'));
 await page.evaluate(()=>document.fonts.ready);
 await page.emulateMedia({media:'print'});
 console.log(JSON.stringify(await page.evaluate(()=>({images:[...document.images].map(e=>({alt:e.alt,loaded:e.complete&&e.naturalWidth>0})),blocks:[...document.querySelector('.page').children].map(e=>({tag:e.className,top:e.getBoundingClientRect().top,bottom:e.getBoundingClientRect().bottom})),highlights:[...document.querySelectorAll('.highlight')].map(e=>({height:e.clientHeight,scroll:e.scrollHeight}))})),null,2));
 await page.pdf({path:path.join(out,'solent-visit-a4-v2.pdf'),format:'A4',printBackground:true,preferCSSPageSize:true});
 await page.screenshot({path:path.join(out,'solent-visit-a4-v2.png'),fullPage:true});
 for (const kind of ['delivery','portal']){
   await page.goto('file:///'+path.join(out,`mockup-${kind}.html`).replaceAll('\\','/'));
   await page.evaluate(()=>document.fonts.ready);
   await page.locator('.scene').screenshot({path:path.join(out,`mockup-${kind}.png`),omitBackground:true});
 }
 await browser.close();
})();
