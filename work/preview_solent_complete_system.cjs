const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),path=require('path');
(async()=>{
 const out=path.resolve('output/pdf/solent-complete-system');
 const image=n=>'data:image/png;base64,'+fs.readFileSync(path.join(out,`print-${n}.png`)).toString('base64');
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:1040,height:800},deviceScaleFactor:2});
 await page.setContent(`<style>*{box-sizing:border-box}body{margin:0;background:#edf2f2;font-family:Arial}.preview{width:1040px;padding:20px}.title{color:#142e3a;font-size:23px;font-weight:700;margin-bottom:15px}.pages{display:flex;gap:16px}.pages img{width:492px;height:auto;display:block;box-shadow:0 2px 9px #142e3a20}</style><main class="preview"><div class="title">SOLENT · COMPLETE SYSTEM / A4</div><div class="pages"><img src="${image(1)}"><img src="${image(2)}"></div></main>`);
 await page.evaluate(async()=>{await Promise.all([...document.images].map(i=>i.decode()));await new Promise(r=>requestAnimationFrame(()=>requestAnimationFrame(r)));});
 await page.locator('.preview').screenshot({path:path.join(out,'Solent-Complete-System-Preview.png')});
 await browser.close();
})();
