const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-handout-versions/version-2');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:3});
 await page.emulateMedia({media:'print'});
 await page.goto('file:///'+path.join(out,'Solent-Version-2.html').replaceAll('\\','/'));
 await page.evaluate(()=>document.fonts.ready);
 console.log(JSON.stringify(await page.evaluate(()=>({pages:document.querySelectorAll('.page').length,images:[...document.images].every(i=>i.complete&&i.naturalWidth>0),study:{client:document.querySelector('.study').clientHeight,scroll:document.querySelector('.study').scrollHeight},frontText:document.querySelector('.front').innerText})),null,2));
 await page.pdf({path:path.join(out,'Solent-Version-2.pdf'),format:'A4',printBackground:true,preferCSSPageSize:true});
 for(let i=0;i<2;i++)await page.locator('.page').nth(i).screenshot({path:path.join(out,i===0?'front.png':'back.png')});
 await browser.close();
})();
