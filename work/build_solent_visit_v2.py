from pathlib import Path
import base64, json, shutil

ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'output/pdf/solent-visit-v2'
OUT.mkdir(parents=True,exist_ok=True)
TMP=Path(r'C:\Users\Yazan\AppData\Local\Temp')
def data(p,m='image/png'):
    return 'data:'+m+';base64,'+base64.b64encode(Path(p).read_bytes()).decode()
sources={
 'delivery':'codex-clipboard-26c433cc-723e-43dc-9d28-f4357a4b86e5.png',
 'statement':'codex-clipboard-c6d2b335-1968-4a9f-b790-a62501744820.png',
 'production':'codex-clipboard-73467b54-e303-449f-ad8d-6d41e44d66ef.png',
 'report':'codex-clipboard-d0546cd4-e4c7-46d9-9e0b-267d76409ae3.png',
 'newcase':'codex-clipboard-6f49cff1-8262-4603-87c2-45925acbb015.png',
}
assets={}
for key,name in sources.items():
    shutil.copyfile(TMP/name,OUT/(key+'.png'))
    assets[key]=data(OUT/(key+'.png'))
assets['monitor']=data(OUT/'live-monitor-concept.png')
assets['portal']=data(ROOT/'output/playwright/fixture-portal-login-390.png')
assets['font']=data(ROOT/'output/pdf/assets/Cairo-VariableFont.ttf','font/ttf')
assets['logo']=data(r'C:\Users\Yazan\Desktop\Projects\Solent\logo\solent_h_png.png')
assets['korvion']=data(r'C:\Users\Yazan\Desktop\Projects\Korvion\logo\Untitled-1-01-01.png')
assets['qr']=data(ROOT/'output/pdf/solent-visit/whatsapp.svg','image/svg+xml')

def img(key,cls='',alt=''):
    return '<img class="'+cls+'" src="'+assets[key]+'" alt="'+alt+'">'
def mini(key,cls):
    return '<div class="mini '+cls+'"><div class="mini-display">'+img(key)+'</div><i></i></div>'

delivery='''<div class="scene delivery-scene">'''+mini('monitor','back-monitor')+mini('production','back-production')+'''<div class="laptop"><div class="laptop-lid"><div class="camera"></div><div class="laptop-display">'''+img('delivery',alt='جدول التسليم من Solent')+'''</div></div><div class="laptop-base"><i></i></div></div><div class="scene-floor"></div></div>'''
portal='''<div class="scene portal-scene">'''+mini('report','back-report')+mini('newcase','back-newcase')+'''<div class="desktop"><div class="desktop-bezel"><div class="desktop-display">'''+img('statement',alt='كشف الحساب والأرصدة في Solent')+'''</div></div><div class="desktop-chin"></div><div class="desktop-neck"></div><div class="desktop-foot"></div></div><div class="phone"><div class="phone-screen">'''+img('portal',alt='تسجيل الدخول إلى بوابة الأطباء')+'''</div><i class="phone-camera"></i><i class="phone-home"></i></div><div class="scene-floor"></div></div>'''

css='''
@font-face{font-family:Cairo;src:url(__FONT__);font-weight:200 1000}
@page{size:A4;margin:0}*{box-sizing:border-box}html,body{margin:0;padding:0}body{background:#e9eeee;color:#142e3a;font-family:Cairo,Arial,sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.page{position:relative;width:210mm;height:297mm;margin:auto;background:#fff;overflow:hidden}
.top{position:absolute;top:10mm;left:11mm;right:11mm;height:11mm;display:flex;align-items:center;justify-content:space-between}.top .logo{width:42mm;filter:brightness(0)}.top .eyebrow{text-align:left;font-size:8.4pt;line-height:1.7;color:#5c747b}.eyebrow b{color:#13857f;font-size:9pt;font-weight:800}
.hero{position:absolute;top:25mm;left:11mm;right:11mm}.hero h1{font-size:25.5pt;letter-spacing:-.4px;line-height:1.36;font-weight:850;margin:0}.hero h1 span{color:#13857f}.hero p{font-size:9.1pt;line-height:1.7;margin:2.3mm 0 0;color:#57717b}
.highlights{position:absolute;top:65mm;left:11mm;right:11mm;height:55mm;display:grid;grid-template-columns:1fr 1fr;gap:3.5mm 6mm;border-top:1px solid #dde8e8;padding-top:3.3mm}
.highlight{position:relative;padding-right:8mm}.highlight .num{position:absolute;right:0;top:.6mm;color:#13857f;background:#eaf5f3;border-radius:1.5mm;font-size:7.8pt;font-weight:800;width:5.8mm;height:5.8mm;line-height:5.8mm;text-align:center;font-family:Arial}
.highlight h3{font-size:10pt;line-height:1.5;margin:0 0 .7mm;font-weight:800}.highlight p{font-size:8.1pt;line-height:1.75;margin:0;color:#58717a}
.showcase{position:absolute;left:7mm;right:11mm;border-radius:4mm;background:linear-gradient(100deg,#eef6f5 0%,#f7faf9 68%,#fff 100%);overflow:visible}
.showcase.delivery{top:126mm;height:58mm}.showcase.portal{top:188mm;height:60mm;background:linear-gradient(100deg,#edf2f6 0%,#f8fafb 68%,#fff 100%)}
.scene-copy{position:absolute;right:0;top:12mm;width:47mm;z-index:5}.scene-copy .kicker{font-size:7pt;letter-spacing:.4px;color:#13857f;font-weight:800;margin-bottom:1mm}.scene-copy h2{font-size:14pt;font-weight:850;line-height:1.45;margin:0 0 2mm}.scene-copy p{font-size:8.4pt;line-height:1.8;color:#58717a;margin:0}.scene-copy .pill{font-size:7pt;display:inline-block;padding:.6mm 2mm;border-radius:2mm;background:#e5f2ef;color:#176b65;font-weight:700;margin-top:2mm}
.scene{position:absolute;left:0;top:0;width:136mm;height:100%;direction:ltr;isolation:isolate}.scene-floor{position:absolute;left:4mm;bottom:1mm;width:125mm;height:4mm;background:radial-gradient(ellipse,#152d3b28,transparent 70%);z-index:-1}
.mini{position:absolute;z-index:-1;opacity:.42;filter:saturate(.55);transform-origin:center bottom}.mini-display{border:1mm solid #687a81;border-radius:1mm;background:#fff;overflow:hidden}.mini img{display:block;width:100%;height:100%;object-fit:cover;object-position:top}.mini i{display:block;width:22%;height:2mm;background:#9daeb4;margin:auto}
.back-monitor{left:1mm;top:3mm;width:61mm;height:33mm;transform:rotate(-7deg)}.back-monitor .mini-display{height:31mm}.back-production{left:67mm;top:2mm;width:55mm;height:30mm;transform:rotate(5deg)}.back-production .mini-display{height:28mm}
.laptop{position:absolute;left:13mm;top:10mm;width:113mm;z-index:2}.laptop-lid{position:relative;background:#243740;border:1px solid #172b34;padding:2.2mm 1.8mm 2mm;border-radius:2.5mm 2.5mm 1mm 1mm;box-shadow:0 2mm 4mm #193c4320}.camera{position:absolute;top:.75mm;left:50%;width:.65mm;height:.65mm;border-radius:50%;background:#668289}.laptop-display{height:39mm;overflow:hidden;background:#fff;border-radius:.4mm}.laptop-display img{width:100%;height:100%;object-fit:cover;object-position:50% 100%;display:block}.laptop-base{height:2.3mm;background:linear-gradient(#dce3e6,#9caaaf);width:123mm;margin-left:-5mm;border-radius:.4mm .4mm 5mm 5mm;box-shadow:0 1mm 1mm #152c3222}.laptop-base i{display:block;width:16mm;height:.7mm;background:#81939b;border-radius:0 0 2mm 2mm;margin:auto}
.desktop{position:absolute;left:28mm;top:6mm;width:97mm;z-index:2}.desktop-bezel{padding:1.7mm;background:#1e303b;border:1px solid #0e242e;border-radius:2mm 2mm 0 0;box-shadow:0 2mm 4mm #142e3a20}.desktop-display{height:38mm;overflow:hidden;background:white}.desktop-display img{display:block;width:100%;height:100%;object-fit:cover;object-position:50% 10%}.desktop-chin{height:3mm;background:linear-gradient(#e0e6e7,#c1cdd1);border-radius:0 0 1.7mm 1.7mm}.desktop-neck{width:13mm;height:5mm;background:linear-gradient(90deg,#a4b1b6,#dfe5e7,#a4b1b6);margin:auto;clip-path:polygon(25% 0,75% 0,100% 100%,0 100%)}.desktop-foot{width:28mm;height:1.2mm;background:#abbac0;border-radius:50% 50% 1mm 1mm;margin:auto;box-shadow:0 .5mm 1mm #142e3a22}
.phone{position:absolute;left:8mm;top:1mm;width:27mm;height:56.8mm;padding:1.2mm;background:#192d38;border-radius:4mm;border:.3mm solid #5b727d;box-shadow:1mm 2mm 4mm #142e3a35;z-index:4;transform:rotate(-4deg)}.phone-screen{width:100%;height:100%;overflow:hidden;background:#f3f4f4;border-radius:2.8mm}.phone-screen img{width:100%;display:block;min-height:100%;object-fit:cover;object-position:top}.phone-camera{position:absolute;top:1.8mm;left:9.5mm;width:8mm;height:1.8mm;border-radius:2mm;background:#142e3a}.phone-home{position:absolute;bottom:1.9mm;left:8.8mm;width:9mm;height:.65mm;border-radius:1mm;background:#273c48}
.back-report{left:0;top:14mm;width:42mm;transform:rotate(-9deg)}.back-report .mini-display{height:30mm}.back-newcase{left:82mm;top:0;width:45mm;transform:rotate(6deg)}.back-newcase .mini-display{height:29mm}
.contact{position:absolute;left:11mm;right:11mm;top:254mm;height:29mm;background:#142e3a;border-radius:3.5mm;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:3mm 4mm;gap:5mm}.contact .cta{flex:1}.contact h2{font-size:11.1pt;line-height:1.6;margin:0;font-weight:800}.contact p{font-size:7.6pt;line-height:1.6;color:#c7dede;margin:.4mm 0 0}.person{direction:ltr;text-align:right;font-family:Arial;font-size:9.1pt;line-height:1.5;margin-bottom:1mm;font-weight:700}.phone-number{font-family:Arial;font-size:16.2pt;line-height:1.3;letter-spacing:.25px;display:block;direction:ltr;text-align:right;white-space:nowrap;color:#fff;text-decoration:none;font-weight:700}.contact-data{flex:none}.qr{display:block;width:22mm;height:22mm;background:white;border-radius:1mm}.qr img{width:100%;height:100%;display:block}.footer{position:absolute;left:11mm;right:11mm;top:287mm;display:flex;justify-content:space-between;align-items:center}.footer img{width:25mm}.footer span{font-size:6pt;color:#7d8e94;line-height:1.4}
@media screen{.page{margin:16px auto;box-shadow:0 8px 40px #17353e25}}
'''.replace('__FONT__',assets['font'])
features=[
 ('أرقام مختبرك قدّامك','اعرف أكثر الأطباء شغلًا، تكلفة المواد، وربحك الشهري.'),
 ('تسعير تلقائي حسب كل طبيب','كل حالة حسب قائمة أسعار الطبيب، لتقلّل أخطاء التسعير والنسيان.'),
 ('تفاصيل الحالة بمكان واحد','الشغل واضح للفريق، وما بتعتمد على ذاكرة موظف واحد.'),
 ('أرشيف بترجعله بثواني','صور وتفاصيل أي حالة قديمة بتلاقيها لما يرجع نفس المريض.'),
 ('بوابة خاصة للأطباء','حالات الطبيب ورصيده وكشف حسابه، لتقلّ اتصالات الاستفسار.'),
 ('متابعة التسليم والتوصيل','مواعيد واضحة ومتابعة لكل حالة، لتقلّل التأخير.'),
]
hl=''.join('<article class="highlight"><span class="num">'+str(i+1)+'</span><h3>'+h+'</h3><p>'+p+'</p></article>' for i,(h,p) in enumerate(features))
body='''<main class="page"><header class="top">'''+img('logo','logo','Solent')+'''<div class="eyebrow"><b>إدارة مختبرات الأسنان</b><br>من استلام الحالة لحد التسليم</div></header><section class="hero"><h1>اعرف كل حالة وين وصلت،<br><span>ومتى لازم تتسلّم.</span></h1><p>شغل المختبر، تفاصيل الحالات، ومتابعة الأطباء والتسليم… بمكان واحد.</p></section><section class="highlights">'''+hl+'''</section>
<section class="showcase delivery">'''+delivery+'''<div class="scene-copy"><div class="kicker">التسليم والتوصيل</div><h2>موعد كل حالة<br>قدّامك بوضوح.</h2><p>تابع جدول التسليم وحالة كل طلب، ونظّم الشغل حسب المواعيد.</p><span class="pill">متابعة أوضح • تأخير أقل</span></div></section>
<section class="showcase portal">'''+portal+'''<div class="scene-copy"><div class="kicker">بوابة الأطباء والحسابات</div><h2>الطبيب بيتابع،<br>وإنت بتوفّر وقتك.</h2><p>دخول خاص للطبيب لمتابعة حالاته ورصيده وكشف حسابه بالتفصيل.</p><span class="pill">حالات • أرصدة • كشف حساب</span></div></section>
<section class="contact"><div class="cta"><h2>خلّينا نفرجيك كيف بناسب مختبرك</h2><p>عرض مختصر، بدون أي التزام بالشراء.<br>امسح الرمز أو تواصل معنا على واتساب.</p></div><div class="contact-data"><div class="person">Yazan Mohammad Shratih</div><a class="phone-number" href="https://wa.me/962788160099">+962 788 16 0099</a></div><a class="qr" href="https://wa.me/962788160099">'''+img('qr',alt='التواصل عبر واتساب')+'''</a></section><footer class="footer"><span>Solent من شركة Korvion<br>لقطات من بيئة تجريبية • شاشة المتابعة في الخلفية بتصميم تصوري</span>'''+img('korvion',alt='KORVION')+'''</footer></main>'''
doc='<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>Solent | مختبرك بصورة أوضح</title><style>'+css+'</style></head><body>'+body+'</body></html>'
(OUT/'solent-visit-a4-v2.html').write_text(doc,encoding='utf-8')
(OUT/'mockup-delivery.html').write_text('<!doctype html><html><meta charset="utf-8"><style>'+css+'body{background:transparent}.scene{position:relative;width:136mm;height:58mm;left:0;top:0;background:#f6faf9}</style>'+delivery+'</html>',encoding='utf-8')
(OUT/'mockup-portal.html').write_text('<!doctype html><html><meta charset="utf-8"><style>'+css+'body{background:transparent}.scene{position:relative;width:136mm;height:60mm;left:0;top:0;background:#f6faf9}</style>'+portal+'</html>',encoding='utf-8')
(OUT/'asset-sources.json').write_text(json.dumps({'screenshots':sources,'phone':'existing project fixture-portal-login-390.png','monitor':'ImageGen edit; visual concept only','whatsapp':'https://wa.me/962788160099'},ensure_ascii=False,indent=2),encoding='utf-8')
print(OUT/'solent-visit-a4-v2.html')
