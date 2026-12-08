const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-design-1-options');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:1040,height:800},deviceScaleFactor:2});
 if(process.argv.includes('--logo')){
  const raw=fs.readFileSync('C:/Users/Yazan/Desktop/Projects/Solent/logo/solent_h_svg.svg','utf8').match(/<svg\b[\s\S]*?<\/svg>/)[0];
  await page.setContent(`<style>body{margin:0}svg{display:block;width:800px;height:auto}</style>${raw}`);
  await page.locator('svg').screenshot({path:path.join(out,'solent-black.png'),omitBackground:true});
 }else{
  const data=(name)=>'data:image/png;base64,'+fs.readFileSync(path.join(out,name)).toString('base64');
  for(const v of ['A','B']){
   await page.setContent(`<style>*{box-sizing:border-box}body{margin:0;background:#edf2f2;font-family:Arial}.option{padding:20px;width:1040px}.head{color:#142e3a;font-size:24px;font-weight:700;margin-bottom:15px}.pages{display:flex;gap:16px}.pages img{width:492px;height:auto;display:block;box-shadow:0 2px 9px #142e3a20}</style><main class="option"><div class="head">OPTION ${v} · A4 / 2 PAGES</div><div class="pages"><img src="${data(v+'-print-1.png')}"><img src="${data(v+'-print-2.png')}"></div></main>`);
   await page.evaluate(async()=>{await Promise.all([...document.images].map(i=>i.decode()));await new Promise(r=>requestAnimationFrame(()=>requestAnimationFrame(r)));});
   await page.locator('.option').screenshot({path:path.join(out,`Option-${v}-preview.png`)});
  }
 }
 await browser.close();
})();
