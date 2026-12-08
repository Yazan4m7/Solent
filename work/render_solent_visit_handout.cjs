const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-visit');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:2});
 await page.goto('file:///'+path.join(out,'solent-visit-a4.html').replaceAll('\\','/'));
 await page.evaluate(()=>document.fonts.ready);
 await page.emulateMedia({media:'print'});
 console.log(JSON.stringify(await page.evaluate(()=>({blocks:[...document.querySelector('.page').children].map(e=>({tag:e.className,top:e.getBoundingClientRect().top,bottom:e.getBoundingClientRect().bottom})),images:[...document.images].map(e=>({loaded:e.complete&&e.naturalWidth>0}))})),null,2));
 await page.pdf({path:path.join(out,'solent-visit-a4.pdf'),format:'A4',printBackground:true,preferCSSPageSize:true});
 await page.screenshot({path:path.join(out,'solent-visit-preview.png'),fullPage:true});
 await browser.close();
})();
