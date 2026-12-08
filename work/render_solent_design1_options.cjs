const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const path=require('path');
const fs=require('fs');
(async()=>{
 const out=path.resolve('output/pdf/solent-design-1-options');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:2});
 await page.emulateMedia({media:'print'});
 let all=[];
 for(const variant of ['A','B']){
  await page.goto('file:///'+path.join(out,`Solent-Design-1-${variant}.html`).replaceAll('\\','/'));
  await page.evaluate(()=>document.fonts.ready);
  const checks=await page.evaluate(()=>({pages:document.querySelectorAll('main.page').length,images:[...document.images].every(i=>i.complete&&i.naturalWidth>0),footerCounts:[...document.querySelectorAll('main.page')].map(p=>p.querySelectorAll('.contact').length),overflow:[...document.querySelectorAll('.screen,.copy,.phone-inner,.studies')].filter(e=>e.scrollHeight>e.clientHeight+3).map(e=>({cls:e.className,client:e.clientHeight,scroll:e.scrollHeight})),forbidden:document.body.textContent.includes('تفاصيل مكبّرة'),phoneTitle:document.querySelector('.phone').textContent.includes('بوابة الأطباء')}));
  all.push({variant,...checks});
  if(checks.pages!==2||!checks.images||checks.footerCounts.join(',')!=='0,1'||checks.phoneTitle||checks.forbidden)throw Error(JSON.stringify(checks));
  await page.pdf({path:path.join(out,`Solent-Design-1-${variant}.pdf`),format:'A4',preferCSSPageSize:true,printBackground:true});
  for(let n=0;n<2;n++)await page.locator('main.page').nth(n).screenshot({path:path.join(out,`${variant}-page-${n+1}.png`)});
 }
 fs.writeFileSync(path.join(out,'render-checks.json'),JSON.stringify(all,null,2));
 console.log(JSON.stringify(all,null,2));
 await browser.close();
})();
