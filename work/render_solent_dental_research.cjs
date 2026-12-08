const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-dental-research');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:2});
 await page.emulateMedia({media:'print'});
 await page.goto('file:///'+path.join(out,'Solent-Option-A-Refined.html').replaceAll('\\','/'));
 await page.evaluate(async()=>{await document.fonts.ready;await Promise.all([...document.images].map(i=>i.decode()));});
 const checks=await page.evaluate(()=>({pages:document.querySelectorAll('.page').length,footerCounts:[...document.querySelectorAll('.page')].map(p=>p.querySelectorAll('.contact').length),order:[...document.querySelectorAll('.row h2')].map(e=>e.textContent),overflow:[...document.querySelectorAll('.screen,.phone-inner,.studies')].filter(e=>e.scrollHeight>e.clientHeight+2).map(e=>({cls:e.className,child:e.firstElementChild?.className,client:e.clientHeight,scroll:e.scrollHeight})),gaps:[...document.querySelectorAll('.page')].map(p=>{const arts=[...p.querySelectorAll('.row .art,.row .portal-art')].map(e=>e.getBoundingClientRect());return arts.slice(1).map((e,i)=>Math.round((e.top-arts[i].bottom)*100)/100)}),removed:!document.body.textContent.includes('ليست قياسًا لنتائج'),hanging:document.querySelectorAll('.hanging').length}));
 checks.footer=await page.evaluate(()=>{
  const sources=document.querySelector('.back>.source-line').getBoundingClientRect();
  const footer=document.querySelector('.contact').getBoundingClientRect();
  const qr=document.querySelector('.contact .qr').getBoundingClientRect();
  const data=document.querySelector('.contact-data').getBoundingClientRect();
  return {sourceGap:footer.top-sources.bottom,topAlignment:Math.abs(qr.top-data.top),contactGap:data.left-qr.right,qrInsidePage:qr.bottom<=document.querySelector('.back').getBoundingClientRect().bottom,name:document.querySelector('.contact-data b').textContent,headlineRemoved:!document.querySelector('.back .headline'),taglineRemoved:!document.querySelector('.back .close')};
 });
 if(Math.abs(checks.footer.sourceGap-5)>.2||checks.footer.topAlignment>.2||!checks.footer.qrInsidePage||!checks.footer.headlineRemoved||!checks.footer.taglineRemoved||checks.footer.name!=='Yazan Mohammad Shrateh')throw Error(JSON.stringify(checks.footer));
 if(checks.pages!==2||checks.footerCounts.join(',')!=='0,1'||!checks.removed||checks.hanging||checks.overflow.length||checks.gaps.flat().some(g=>g<15))throw Error(JSON.stringify(checks));
 fs.writeFileSync(path.join(out,'render-checks.json'),JSON.stringify(checks,null,2));console.log(JSON.stringify(checks,null,2));
 await page.pdf({path:path.join(out,'Solent-Option-A-Refined.pdf'),format:'A4',preferCSSPageSize:true,printBackground:true});
 for(let n=0;n<2;n++)await page.locator('.page').nth(n).screenshot({path:path.join(out,`page-${n+1}.png`)});
 const parts=path.resolve('tmp/pdfs/solent-option-a-refined');fs.mkdirSync(parts,{recursive:true});
 for(let n=0;n<2;n++){
  await page.evaluate(n=>[...document.querySelectorAll('main.page')].forEach((e,i)=>e.style.display=i===n?'block':'none'),n);
  await page.pdf({path:path.join(parts,`sheet-${n+1}.pdf`),format:'A4',preferCSSPageSize:true,printBackground:true});
 }
 await browser.close();
})();
