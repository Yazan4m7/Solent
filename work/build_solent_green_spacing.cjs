const {chromium}=require('C:/Users/Yazan/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),path=require('path');
const base=path.resolve('output/pdf/solent-dental-research/Solent-Option-A-Refined.html');
const out=path.resolve('output/pdf/solent-green-spacing');
const css=`
.front .headline h1{font-size:22pt;line-height:1.4;letter-spacing:-.3px}.front .headline h1 .lead{display:block;color:#142e3a;font-size:22pt}.front .headline h1 .accent{display:block;color:#13857f;font-size:30pt;line-height:1.4}.front .headline p{margin-top:2mm}
.macbook{transform:scale(.9);transform-origin:center center}.portal-art{transform:scale(.9);transform-origin:left top}
.front .delivery-row{top:83mm}.front .report-row{top:155mm}.front .pricing-row{top:227mm}
.back .merged-row{top:35mm;height:53mm;align-items:center}.back .merged-row .copy{width:78mm}.back .merged-row h2{font-size:14.2pt;line-height:1.4}.back .merged-row .copy p{font-size:9.7pt;line-height:1.7}.back .merged-row .benefit-line{font-size:9pt;line-height:1.55}
.back .portal-row{top:98mm;height:50mm}.back .portal-row .copy{width:68mm}.back .portal-art{height:56mm}
.system-row{position:absolute;left:14mm;right:14mm;top:160mm;height:auto;display:block;direction:rtl}.system-head{display:flex;gap:3mm;align-items:baseline;margin-bottom:2mm}.system-head .index{margin:0;line-height:1}.system-head h2{font-size:15pt;font-weight:850;line-height:1.4;margin:0}.rework{font-size:8.8pt;line-height:1.55;margin:0 0 2mm;color:#526e78}.rework strong{color:#142e3a;font-weight:800}.features{display:grid;grid-template-columns:1fr 1fr;column-gap:7mm;row-gap:1.4mm;margin:0;padding:0;list-style:none}.features li{display:flex;gap:1.7mm;align-items:baseline;font-size:8.8pt;line-height:1.5;color:#526e78}.features li:before{content:"";width:1.1mm;height:1.1mm;flex:none;background:#7ea9a4;border-radius:50%;align-self:flex-start;margin-top:2mm}.features .wide{grid-column:1/-1}.system-row .benefit-line{font-size:10pt;line-height:1.4;margin-top:2.2mm}
.studies{top:227mm;height:48mm;padding-top:1.5mm}.studies header{margin-bottom:.6mm}.studies h3{font-size:9.5pt}.dental-study{margin:.6mm 0 1.2mm;padding:.7mm 2mm 1mm 0}.dental-head strong{font-size:8.6pt}.dental-head>span{font-size:6.8pt}.dental-results{margin-top:.8mm;gap:7mm}.dental-results bdi{font-size:11.8pt}.dental-results span{font-size:7.1pt}
.study-badges{display:grid;grid-template-columns:repeat(3,1fr);gap:6mm;direction:rtl;margin-top:1mm}.study-badge{text-align:center;display:flex;flex-direction:column;align-items:center;gap:1.1mm}.badge-number{width:14mm;height:14mm;display:flex;align-items:center;justify-content:center;border:1px solid #bad7cf;border-radius:50%;background:#f0f7f4;color:#13857f;font:700 16pt Arial;direction:ltr;box-shadow:0 .4mm .8mm #142e3a05}.badge-number.range{width:30mm;border-radius:8mm;font-size:12.5pt}.badge-title{font-size:7.7pt;line-height:1.4;font-weight:800;color:#142e3a}.badge-detail{font-size:6.7pt;line-height:1.4;color:#70858d}.badge-detail bdi{direction:ltr;unicode-bidi:isolate}
.brand>div{text-align:left}.brand small{margin:0;letter-spacing:1.4px}.brand-ar{display:block;margin-top:1.6mm;color:#13857f;font-size:9pt;line-height:1.5;font-weight:800}
.front .delivery-row{top:77mm;height:56mm}.front .report-row{top:147mm;height:56mm}.front .pricing-row{top:217mm;height:56mm}
.front .benefit-line{font-size:20pt;line-height:1.3;margin-top:2.2mm}.back .benefit-line{font-size:18pt;line-height:1.3}.system-row .benefit-line{font-size:20pt;line-height:1.3}
.back .merged-row{top:30mm;height:auto;display:grid;grid-template-columns:78mm 90mm;column-gap:14mm;row-gap:2mm}.back .merged-row .copy{grid-column:1;grid-row:1}.back .merged-row .art{grid-column:2;grid-row:1;height:44mm;display:flex;align-items:center;justify-content:center}.back .merged-row>.wide-benefit{grid-column:1/-1;grid-row:2;margin:0;font-size:18pt;line-height:1.3}
.back .portal-row{top:94mm;height:50mm}.system-row{top:153mm}.rework{font-size:8.5pt;line-height:1.45}.features li{font-size:8.5pt;line-height:1.4}.features{row-gap:1.3mm}.rework-impact{color:#000}
.studies{top:216mm;height:53mm;padding-top:2mm}.studies header{margin-bottom:2mm}.dental-study{margin:1mm 0 2mm;padding:1mm 2mm 1.5mm 0}.dental-results{margin-top:1.3mm}.study-badges{margin-top:2mm;column-gap:8mm}.study-badge{gap:2mm}.badge-title{line-height:1.35}.badge-detail{line-height:1.45}
.page.back>.source-line{bottom:calc(16mm + 10px)}
`;
(async()=>{
 fs.mkdirSync(out,{recursive:true});
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage({viewport:{width:794,height:1123},deviceScaleFactor:2});
 await page.emulateMedia({media:'print'});
 await page.goto('file:///'+base.replaceAll('\\','/'));
 await page.evaluate(async()=>{await document.fonts.ready;await Promise.all([...document.images].map(i=>i.decode()));});
 await page.evaluate(()=>{
  const headline=document.querySelector('.front .headline h1');
  headline.innerHTML='<span class="lead">قلل التأخير والمكالمات،</span><span class="accent">زِد دخلك.</span>';
  const report=document.querySelector('.report-row .copy');
  report.querySelector('h2').textContent='تقارير وأرقام مختبرك قدامك';
  report.querySelector('p').textContent='اعرف مين الطبيب اللي بيجيب أكثر شغل، وأي مادة بتكلفك أكثر، وكم دخلك الشهري، وكم حالة إعادة.';
  const merged=document.querySelector('.back .monitor-row');
  merged.className='row merged-row';
  merged.querySelector('h2').textContent='كل حالة وتاريخها بمكان واحد';
  merged.querySelector('.copy p').textContent='شوف كل حالة بمرحلتها، ومين مسؤول عنها، وموعد تسليمها، وارجع لأي حالة قديمة بصورها وتفاصيلها.';
  const benefit=merged.querySelector('.benefit-line');
  benefit.textContent='جاوب الدكتور بسرعة، وشغلك ما بيعتمد على ذاكرة موظف واحد';
  const archive=document.querySelector('.back .archive-row');
  const archiveDevice=archive.querySelector('.macbook').cloneNode(true);
  archiveDevice.querySelector('.ui-title').innerHTML='الحالة وتاريخها <small>CASE HISTORY</small>';
  const fields=archiveDevice.querySelector('.case-info');
  fields.innerHTML='<div><label>الحالة</label><b>حالة 007</b></div><div><label>المسؤول</label><b>فني القسم</b></div><div><label>موعد التسليم</label><b>08 Feb 2026</b></div>';
  merged.querySelector('.art').replaceChildren(archiveDevice);
  archive.remove();
  benefit.classList.add('wide-benefit');
  merged.append(benefit);
  document.querySelector('.portal-row .index').textContent='05';
  const system=document.createElement('section');
  system.className='row system-row';
  system.innerHTML=`<header class="system-head"><span class="index">06</span><h2>نظام كامل، مش شاشة وحدة</h2></header><p class="rework"><strong>الإعادة والتعديل جزء أساسي من النظام:</strong> كل إعادة أو تعديل بترجع للإنتاج بتفاصيلها وسببها، وبتنعكس على كشف الحساب وبتظهر تقارير مخصصة للإعادات.</p><ul class="features"><li>توزيع الحالات على الموظفين</li><li>صلاحيات وشاشة مخصصة لكل موظف</li><li>تتبّع دفعات الأطباء</li><li>تتبّع الزرعات</li><li class="wide">تعديل قيمة أي حالة بأي وقت، وكشف الحساب بيتحدّث تلقائيًا</li><li>نشاط الحالات حسب المحافظة</li><li>حماية لبياناتك</li><li>تحديثات مستمرة ودعم فني</li></ul><div class="benefit-line">كل شي بمكان واحد</div>`;
  const studies=document.querySelector('.studies');
  studies.before(system);
  studies.querySelectorAll('.proof').forEach(e=>e.remove());
  const badges=document.createElement('div');
  badges.className='study-badges';
  badges.innerHTML=`<div class="study-badge"><div class="badge-number">21%</div><div class="badge-title">انخفاض بمتوسط<br>زمن المعالجة</div><div class="badge-detail"><bdi>73.8 → 58.3</bdi> دقيقة</div></div><div class="study-badge"><div class="badge-number">43%</div><div class="badge-title">وقت أقل<br>لمراجعة النتائج</div><div class="badge-detail">توفير 30 ساعة عمل يوميًا</div></div><div class="study-badge"><div class="badge-number range">25% → 0%</div><div class="badge-title">طلبات ناقصة أقل</div><div class="badge-detail">نماذج إلكترونية بحقول إلزامية<br>مقابل النماذج الورقية</div></div>`;
  studies.append(badges);
  document.querySelectorAll('.brand>div').forEach(e=>e.innerHTML='<small>DENTAL LAB MANAGEMENT</small><span class="brand-ar">نظام إدارة مختبرات الأسنان</span>');
  document.querySelector('.front').append(document.querySelector('.back .contact').cloneNode(true));
  const rework=system.querySelector('.rework');
  rework.innerHTML=rework.innerHTML.replace('وسببها، وبتنعكس على كشف الحساب وبتظهر تقارير مخصصة للإعادات.','<span class="rework-impact">وسببها، وبتنعكس على كشف الحساب وبتظهر تقارير مخصصة للإعادات.</span>');
  document.title='Solent | Updated Benefits and Spacing';
 });
 await page.addStyleTag({content:css});
 await page.evaluate(()=>document.fonts.ready);
 const checks=await page.evaluate(()=>{
  const rect=e=>{const r=e.getBoundingClientRect();return {top:r.top,bottom:r.bottom,left:r.left,right:r.right,width:r.width,height:r.height};};
  const back=document.querySelector('.back'),footer=document.querySelector('.back .contact'),refs=document.querySelector('.source-line');
  const sections=[...back.querySelectorAll(':scope>.row,:scope>.studies')].map(e=>({class:e.className,...rect(e)}));
  const sectionGaps=sections.slice(1).map((e,i)=>e.top-sections[i].bottom);
  return {pages:document.querySelectorAll('.page').length,images:[...document.images].every(i=>i.complete&&i.naturalWidth>0),indices:[...document.querySelectorAll('.index')].map(e=>e.textContent),headings:[...document.querySelectorAll('.row h2')].map(e=>e.textContent),hasProfit:document.body.textContent.includes('ربحك'),featureCount:document.querySelectorAll('.features li').length,overflow:[...document.querySelectorAll('.screen,.phone-inner,.studies')].filter(e=>e.scrollHeight>e.clientHeight+2).map(e=>({class:e.className,client:e.clientHeight,scroll:e.scrollHeight})),sections,sectionGaps,sourceGap:rect(footer).top-rect(refs).bottom,footers:[...document.querySelectorAll('.page')].map(e=>e.querySelectorAll('.contact').length),benefitSizes:[...document.querySelectorAll('.benefit-line')].map(e=>getComputedStyle(e).fontSize),impactColor:getComputedStyle(document.querySelector('.rework-impact')).color,titleSizes:{first:getComputedStyle(document.querySelector('.lead')).fontSize,second:getComputedStyle(document.querySelector('.accent')).fontSize}};
 });
 fs.writeFileSync(path.join(out,'render-checks.json'),JSON.stringify(checks,null,2));
 console.log(JSON.stringify(checks,null,2));
 if(checks.pages!==2||!checks.images||checks.hasProfit||checks.featureCount!==8||checks.overflow.length||checks.sectionGaps.some(g=>g<7)||Math.abs(checks.sourceGap-10)>.2||checks.footers.join(',')!=='1,1'||checks.impactColor!=='rgb(0, 0, 0)')throw Error('Print layout check failed');
 fs.writeFileSync(path.join(out,'Solent-Complete-System.html'),await page.content());
 await page.pdf({path:path.join(out,'Solent-Complete-System.pdf'),format:'A4',preferCSSPageSize:true,printBackground:true});
 for(let i=0;i<2;i++)await page.locator('main.page').nth(i).screenshot({path:path.join(out,`page-${i+1}.png`)});
 await browser.close();
})();
