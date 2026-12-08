from pathlib import Path
import base64, shutil, json

ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'output/pdf/solent-visit-v4'
OUT.mkdir(parents=True,exist_ok=True)
def data(path,mime='image/png'):
    return 'data:'+mime+';base64,'+base64.b64encode(Path(path).read_bytes()).decode()
assets={}
for key,file in {'delivery':'delivery.png','statement':'statement.png','report':'report.png','monitor':'live-monitor-concept.png'}.items():
    source=ROOT/'output/pdf/solent-visit-v2'/file
    shutil.copyfile(source,OUT/file)
    assets[key]=data(source)
source=ROOT/'output/playwright/full-case-detail-1440.png'
shutil.copyfile(source,OUT/'case-history.png')
assets['history']=data(source)
assets['font']=data(ROOT/'output/pdf/assets/Cairo-VariableFont.ttf','font/ttf')
assets['logo']=data(r'C:\Users\Yazan\Desktop\Projects\Solent\logo\solent_h_png.png')
assets['korvion']=data(r'C:\Users\Yazan\Desktop\Projects\Korvion\logo\Untitled-1-01-01.png')
assets['qr']=data(ROOT/'output/pdf/solent-visit/whatsapp.svg','image/svg+xml')
def img(key,cls='',alt=''):
    return '<img class="'+cls+'" src="'+assets[key]+'" alt="'+alt+'">'

# New, code-native marketing concept for the portal login. No application files are edited.
portal_css_old='''
*{box-sizing:border-box}body{margin:0;font-family:Cairo,Arial,sans-serif;background:#fff;color:#142e3a;direction:rtl}
.portal-ui{width:390px;height:844px;overflow:hidden;background:#fff;position:relative;direction:rtl}
.portal-brand{height:254px;background:#142e3a;color:#fff;padding:54px 30px 26px;text-align:center;border-radius:0 0 30px 30px}
.portal-brand img{width:170px;height:auto;display:block;margin:0 auto 25px}.portal-brand h1{font-size:27px;line-height:1.45;margin:0 0 8px;font-weight:800}.portal-brand p{font-size:14px;line-height:1.6;color:#c4d9db;margin:0}
.portal-form{padding:36px 29px 0}.portal-form h2{font-size:21px;margin:0 0 6px;font-weight:800}.portal-form .welcome{font-size:13px;color:#6c8089;margin:0 0 25px;line-height:1.7}.portal-form label{font-size:13px;font-weight:700;display:block;margin:18px 0 8px}.portal-input{height:51px;border:1px solid #d9e2e6;border-radius:10px;color:#8da0a8;font-size:12px;padding:15px;background:#fff;display:flex;align-items:center;justify-content:space-between}.portal-input span{font-family:Arial;font-size:16px;color:#80979e}.portal-options{display:flex;align-items:center;justify-content:space-between;font-size:11px;color:#68818a;margin:18px 0 23px}.portal-options em{font-style:normal;color:#13857f;font-weight:700}.portal-options b{font-weight:500}.portal-button{height:51px;background:#13857f;color:#fff;border-radius:10px;text-align:center;line-height:51px;font-size:15px;font-weight:800}.portal-services{display:flex;justify-content:center;gap:23px;text-align:center;margin:29px 26px 0;padding-top:22px;border-top:1px solid #e5ecee}.portal-services div{font-size:10px;color:#6a7e87}.portal-services i{display:block;color:#13857f;font-size:19px;font-family:Arial;font-style:normal;margin-bottom:7px}.portal-bottom{position:absolute;bottom:17px;left:0;right:0;text-align:center;font-size:10px;color:#9badb3;font-family:Arial;letter-spacing:.2px}
'''
portal_markup='''<main class="portal-ui"><header class="portal-brand">'''+img('logo',alt='Solent')+'''<h1>بوابة الأطباء</h1><p>حالاتك وحسابك، بمكان واحد.</p></header><section class="portal-form"><h2>أهلًا فيك</h2><p class="welcome">سجّل دخولك لمتابعة حالاتك وكشف حسابك.</p><label>اسم المستخدم</label><div class="portal-input">أدخل اسم المستخدم<span>♙</span></div><label>كلمة المرور</label><div class="portal-input"><span>••••••••</span><span>◉</span></div><div class="portal-options"><b>□ تذكّرني</b><em>نسيت كلمة المرور؟</em></div><div class="portal-button">تسجيل الدخول</div></section><section class="portal-services"><div><i>▤</i>الحالات</div><div><i>▥</i>الرصيد</div><div><i>≡</i>كشف الحساب</div></section><footer class="portal-bottom">SOLENT · DOCTORS PORTAL</footer></main>'''
def icon(paths):
    return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+paths+'</svg>'
portal_markup=portal_markup.replace('♙',icon('<circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>'))
portal_markup=portal_markup.replace('◉',icon('<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>'))
portal_markup=portal_markup.replace('نسيت كلمة المرور؟','دخول خاص للأطباء')
portal_css='''
.portal-ui{width:390px;height:844px;background:#fff;position:relative;direction:rtl;overflow:hidden;font-family:Cairo,Arial,sans-serif;color:#142e3a}
.portal-brand{position:absolute;left:28px;right:28px;top:69px;text-align:center}
.portal-brand img{width:220px;height:auto;filter:brightness(0);display:block;margin:0 auto}
.portal-intro{position:absolute;top:221px;left:30px;right:30px;text-align:center}
.portal-intro h1{font-size:43px;line-height:1.35;font-weight:850;letter-spacing:-.4px;margin:0}
.portal-intro p{font-size:31px;line-height:1.45;color:#13857f;margin:12px 0 0;font-weight:650}
.portal-form{position:absolute;top:364px;left:28px;right:28px}
.portal-field{margin:0 0 21px}.portal-field label{display:block;font-size:33px;font-weight:700;line-height:1.35;margin:0 0 10px}
.portal-input{height:75px;border:2px solid #cbd8dd;border-radius:10px;padding:0 18px;display:flex;align-items:center;background:#fff;color:#6b838d;font-size:29px;line-height:1.3}
.portal-input.password{direction:ltr;justify-content:flex-end;font-family:Arial;letter-spacing:6px;font-size:34px;color:#142e3a}
.portal-button{margin-top:34px;height:82px;display:flex;align-items:center;justify-content:center;background:#13857f;border-radius:10px;color:#fff;font-size:37px;font-weight:800;white-space:nowrap;line-height:1.2}
.portal-rule{height:3px;width:44px;margin:20px auto 0;background:#a5ceca;border-radius:2px}
'''
portal_markup='<main class="portal-ui"><header class="portal-brand">'+img('logo',alt='Solent')+'</header><section class="portal-intro"><h1>بوابة الأطباء</h1><p>تسجيل الدخول</p><div class="portal-rule"></div></section><section class="portal-form"><div class="portal-field"><label>اسم المستخدم</label><div class="portal-input">اسم المستخدم</div></div><div class="portal-field"><label>كلمة المرور</label><div class="portal-input password">••••••••</div></div><div class="portal-button">دخول البوابة</div></section></main>'
# Use a single responsive scale of the native 390 x 844 concept in the physical phone.
portal_content='<div class="phone"><div class="phone-screen"><div class="portal-scale">'+portal_markup+'</div></div><i class="island"></i><i class="home-bar"></i></div>'

def laptop(key,extra=''):
    crops={'monitor':(26,94,572,330,1831,859),'history':(568,570,390,242,1440,1000),'delivery':(397,349,250,155,854,664),'report':(49,479,355,220,1047,678)}
    x,y,w,h,iw,ih=crops[key]
    screen=svgcrop(key,x,y,w,h,iw,ih)
    if key=='history':
        patient=svgcrop('history',425,202,330,82,1440,1000,'history-patient')
        work=svgcrop('history',530,580,440,110,1440,1000,'history-work')
        screen='<div class="case-stage"><header><strong>ملف الحالة</strong><span>DEMO-015577</span></header>'+patient+work+'</div>'
    return '<div class="laptop '+extra+'"><div class="lid"><i class="camera"></i><div class="display">'+screen+'</div></div><div class="base"><i></i></div></div>'

def svgcrop(key,x,y,w,h,iw,ih,cls=''):
    # Vector viewport crops keep the supplied screenshot pixels and values intact.
    return f'<svg class="{cls}" viewBox="{x} {y} {w} {h}" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg"><image href="{assets[key]}" width="{iw}" height="{ih}"/></svg>'
def desktop():
    payments=svgcrop('statement',545,140,197,68,1262,726,'summary-payment')
    balance=svgcrop('statement',953,140,197,68,1262,726,'summary-balance')
    rows=svgcrop('statement',743,325,405,85,1262,726,'statement-rows')
    screen='<div class="statement-stage"><header class="statement-head">'+img('logo',alt='Solent')+'<strong>كشف الحساب</strong></header><section class="statement-totals">'+payments+balance+'</section><div class="ledger-head"><span>الدفعة</span><span>المبلغ</span><span>الرصيد</span></div>'+rows+'</div>'
    return '<div class="desktop"><div class="desktop-bezel"><div class="desktop-display">'+screen+'</div></div><div class="chin"></div><div class="stand"></div><div class="foot"></div></div>'

css='''
@font-face{font-family:Cairo;src:url(__FONT__);font-weight:200 1000}
@page{size:A4;margin:0}*{box-sizing:border-box}html,body{margin:0;padding:0}body{font-family:Cairo,Arial,sans-serif;color:#142e3a;background:#fff;direction:rtl;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.page{width:210mm;height:297mm;position:relative;overflow:hidden;background:#fff;break-after:page;page-break-after:always;margin:auto}.page:last-child{break-after:auto;page-break-after:auto}
.brandbar{position:absolute;left:14mm;right:14mm;top:11mm;height:12mm;display:flex;justify-content:space-between;align-items:center}.brandbar .logo{width:39mm;filter:brightness(0)}.brandbar .category{font-size:9pt;color:#13857f;text-align:left;font-weight:800;line-height:1.6}.brandbar .category span{font-size:7.2pt;font-weight:500;letter-spacing:1.5px;color:#7c9099;font-family:Arial}
.headline{position:absolute;left:14mm;right:14mm;top:30mm}.headline h1{font-size:26.4pt;line-height:1.45;font-weight:850;margin:0;letter-spacing:-.5px}.headline h1 span{color:#13857f}.headline p{font-size:10pt;line-height:1.8;margin:2mm 0 0;color:#617984}
.row{position:absolute;left:14mm;right:14mm;display:grid;grid-template-columns:84mm 84mm;justify-content:space-between;align-items:center;direction:rtl;background:transparent}.row .copy{direction:rtl}.row h2{font-size:15pt;font-weight:850;line-height:1.55;margin:1mm 0 2.2mm}.row p{font-size:10.5pt;line-height:1.95;margin:0;color:#5a737e}.row .num{font-family:Arial;color:#13857f;font-size:8.5pt;font-weight:700;letter-spacing:1.3px;display:block;margin-bottom:1mm}.caption{font-size:6.7pt;color:#879aa2;text-align:center;margin:3mm 0 0;line-height:1.6;direction:rtl}.art{direction:ltr;position:relative;width:84mm;background:transparent}
.row.one{top:77mm;height:58mm}.row.two{top:141mm;height:58mm}.row.three{top:205mm;height:58mm}.row.two .copy{grid-column:2;grid-row:1}.row.two .art{grid-column:1;grid-row:1}
.laptop{width:82mm;margin:0 auto}.lid{position:relative;background:#243741;border:.25mm solid #1a2d36;padding:2.3mm 1.4mm 1.5mm;border-radius:2.3mm 2.3mm 1mm 1mm;box-shadow:0 1.1mm 2mm #142e3a15}.camera{width:.65mm;height:.65mm;position:absolute;top:.7mm;left:50%;border-radius:50%;background:#70868e}.display{width:100%;height:48.8mm;background:#fff;overflow:hidden;border-radius:.5mm}.display img{width:100%;height:100%;display:block;object-fit:cover;object-position:top}.base{height:1.8mm;width:87mm;margin-left:-2.5mm;background:linear-gradient(#e4e9eb,#a5b3b9);border-radius:.3mm .3mm 3mm 3mm;box-shadow:0 .7mm 1mm #142e3a15}.base i{width:13mm;height:.5mm;display:block;margin:auto;background:#86989f;border-radius:0 0 2mm 2mm}
.monitor-device .display img{object-fit:contain}.history-device .display img{width:125%;height:auto;max-width:none;transform:translate(-3mm,-16mm)}.delivery-device .display img{height:auto;width:100%;transform:translateY(-24mm)}
.report-device .display img{height:auto;width:100%;transform:translateY(-1mm)}
.finance{top:80mm;height:75mm;align-items:start}.finance .art{padding-top:4mm}.finance h2{font-size:14.6pt}.finance p{font-size:10pt}.finance .secondary{margin-top:6mm;padding-top:4mm;border-top:1px solid #e5ebed}.finance .secondary h2{font-size:13.3pt;margin-top:1mm}.finance .secondary p{font-size:9.7pt}
.portal-row{top:174mm;height:85mm;display:block}.portal-row .copy{position:absolute;right:0;top:12mm;width:62mm}.portal-row .copy h2{font-size:17pt}.portal-row .copy p{font-size:10.3pt}.portal-art{position:absolute;left:0;top:0;width:112mm;height:82mm;direction:ltr}.desktop{position:absolute;width:82mm;left:30mm;top:10mm}.desktop-bezel{padding:1.5mm;background:#21353f;border:.2mm solid #132b36;border-radius:1.8mm 1.8mm 0 0;box-shadow:0 1.2mm 2mm #142e3a1a}.desktop-display{height:49.4mm;overflow:hidden;background:#fff}.desktop-display img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block}.chin{height:3mm;background:linear-gradient(#e8edef,#c9d4d8);border-radius:0 0 1.6mm 1.6mm}.stand{width:12mm;height:6mm;background:linear-gradient(90deg,#aab8be,#e6ecef,#aab8be);margin:auto;clip-path:polygon(20% 0,80% 0,100% 100%,0 100%)}.foot{height:1mm;width:28mm;border-radius:50% 50% 1mm 1mm;background:#aebdc4;margin:auto}.portal-art .caption{position:absolute;bottom:0;left:0;right:0;text-align:left;font-size:6.5pt}
.phone{position:absolute;left:0;top:1mm;z-index:2;width:31mm;height:66.9mm;padding:1.15mm;background:#172f3a;border:.25mm solid #68808d;border-radius:4.1mm;box-shadow:.7mm 1.2mm 2.5mm #142e3a28;direction:ltr}.phone-screen{width:100%;height:100%;border-radius:2.9mm;background:white;overflow:hidden;position:relative}.portal-scale{transform:scale(.275);transform-origin:top left;width:390px;height:844px}.island{position:absolute;top:1.9mm;left:11mm;width:9mm;height:1.8mm;border-radius:2mm;background:#0d242f}.home-bar{position:absolute;left:10mm;bottom:1.7mm;width:11mm;height:.6mm;border-radius:1mm;background:#647982}
.contact{position:absolute;top:272mm;left:14mm;right:14mm;height:17mm;border-top:1px solid #dce6e9;padding-top:3mm;display:flex;align-items:center;justify-content:space-between;direction:ltr}.qr{width:15mm;height:15mm;display:block;flex:none}.qr img{width:100%;height:100%;display:block}.details{font-family:Arial;direction:ltr;text-align:left;margin-left:4mm;flex:1}.person{font-weight:700;font-size:9.2pt;line-height:1.6}.number{color:#142e3a;text-decoration:none;font-family:Arial;display:block;font-size:17pt;line-height:1.35;letter-spacing:.4px;font-weight:700}.company{display:flex;flex-direction:column;gap:2mm;align-items:flex-end}.company img{width:27mm;display:block}.company span{font-size:6.4pt;font-family:Arial;letter-spacing:1px;color:#91a0a6}
@media screen{body{background:#e9eeee}.page{margin:14px auto;box-shadow:0 6px 28px #132d3920}}
'''.replace('__FONT__',assets['font'])+portal_css+'''
.display>svg{display:block;width:100%;height:100%;overflow:hidden}
.statement-stage{width:380px;height:239px;transform:scale(.783);transform-origin:top left;background:#fff;position:relative;font-family:Cairo,Arial,sans-serif;direction:ltr}
.statement-head{height:33px;display:flex;align-items:center;justify-content:space-between;padding:1px 9px 4px;border-bottom:1px solid #dce5e8}
.statement-head img{width:68px;height:auto;max-height:26px;object-fit:contain;filter:brightness(0);display:block}.statement-head strong{font-size:22px;line-height:1.3;font-weight:800;direction:rtl}
.statement-totals{position:absolute;left:3px;right:3px;top:41px;height:65px;display:flex;justify-content:space-between;gap:8px}
.statement-totals svg{width:181px;height:63px;display:block}
.ledger-head{position:absolute;left:4px;right:4px;top:118px;height:29px;display:flex;justify-content:space-around;align-items:center;color:#142e3a;background:#eff4f5;font-size:16px;font-weight:800;direction:ltr}
.ledger-head span{width:33.333%;text-align:center;direction:rtl}
.statement-rows{position:absolute;left:3px;top:148px;width:374px;height:79px;display:block}
.case-stage{width:380px;height:235px;transform:scale(.783);transform-origin:top left;position:relative;background:#fff;font-family:Cairo,Arial,sans-serif;direction:rtl}
.case-stage header{height:34px;padding:0 10px;border-bottom:1px solid #dce5e8;display:flex;align-items:center;justify-content:space-between}.case-stage strong{font-size:23px;font-weight:800}.case-stage header span{font-family:Arial;font-size:14px;color:#63808b;direction:ltr}
.history-patient{position:absolute;top:40px;left:12px;width:356px;height:89px;display:block}
.history-work{position:absolute;top:140px;left:12px;width:356px;height:89px;display:block}
'''

def header(category):
    return '<header class="brandbar">'+img('logo','logo','Solent')+'<div class="category">'+category+'<br><span>DENTAL LAB MANAGEMENT</span></div></header>'
def footer(n):
    return '<footer class="contact"><a class="qr" href="https://wa.me/962788160099">'+img('qr',alt='WhatsApp')+'</a><div class="details"><div class="person">Yazan Mohammad Shratih</div><a class="number" href="https://wa.me/962788160099">+962 788 16 0099</a></div><div class="company">'+img('korvion',alt='KORVION')+'<span>SOLENT / '+str(n).zfill(2)+'</span></div></footer>'
def text(num,title,body):
    return '<div class="copy"><span class="num">'+num+'</span><h2>'+title+'</h2><p>'+body+'</p></div>'

p1='<main class="page">'+header('متابعة شغل المختبر')+'''<section class="headline"><h1>اعرف كل حالة وين وصلت،<br><span>ومتى لازم تتسلّم.</span></h1><p>تفاصيل واضحة للفريق، من استلام الحالة لحد التسليم.</p></section>'''
p1+='<section class="row one">'+text('01','تفاصيل الحالة بمكان واحد','تابع المرحلة الحالية والموظف المسؤول وموعد التسليم.<br>شغلك ما بيعتمد على ذاكرة موظف واحد.')+'<div class="art">'+laptop('monitor','monitor-device')+'<div class="caption">شاشة متابعة مراحل الإنتاج • تصوّر بصري</div></div></section>'
p1+='<section class="row two">'+text('02','أرشيف بترجعله بثواني','أي حالة قديمة، بصورها وتفاصيلها، بتلاقيها لما الدكتور يرجع بنفس المريض.')+'<div class="art">'+laptop('history','history-device')+'<div class="caption">تفاصيل العمل داخل ملف الحالة • عرض مكبّر</div></div></section>'
p1+='<section class="row three">'+text('03','متابعة التسليم والتوصيل','مواعيد واضحة ومتابعة لكل حالة.<br>نظّم التسليم حسب التاريخ والوقت، لتقلّل التأخير.')+'<div class="art">'+laptop('delivery','delivery-device')+'<div class="caption">موعد التسليم بالتاريخ والوقت • عرض مكبّر</div></div></section>'+footer(1)+'</main>'

p2='<main class="page">'+header('الحسابات وبوابة الأطباء')+'''<section class="headline"><h1>أرقام واضحة إلك،<br><span>ومتابعة أسهل للدكتور.</span></h1><p>تابع أداء مختبرك، ونظّم حساباتك وتواصلك مع الأطباء.</p></section>'''
p2+='<section class="row finance"><div class="copy"><span class="num">04</span><h2>أرقام مختبرك قدّامك</h2><p>اعرف مين الدكتور اللي بيجيب أكثر شغل، وأي مادة بتكلفك أكثر، وكم ربحك الشهري.</p><div class="secondary"><span class="num">05</span><h2>تسعير تلقائي حسب كل طبيب</h2><p>كل حالة بتتسعّر حسب قائمة أسعار الطبيب، لتقلّل أخطاء التسعير والنسيان.</p></div></div><div class="art">'+laptop('report','report-device')+'<div class="caption">تقرير الوحدات حسب الطبيب والمادة</div></div></section>'
p2+='<section class="row portal-row">'+text('06','بوابة خاصة<br>للأطباء','كل طبيب بيشوف حالاته ورصيده وكشف حسابه بالتفصيل.<br>بتقل اتصالات الاستفسار، وبتصير التفاصيل أوضح للطرفين.')+'<div class="portal-art">'+desktop()+portal_content+'<div class="caption">تصميم توضيحي للبوابة • تفاصيل مكبّرة من كشف الحساب</div></div></section>'+footer(2)+'</main>'

doc='<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>Solent | شغل المختبر والحسابات</title><style>'+css+'</style></head><body>'+p1+p2+'</body></html>'
(OUT/'solent-two-pages.html').write_text(doc,encoding='utf-8')
portal_doc='<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><style>@font-face{font-family:Cairo;src:url('+assets['font']+');font-weight:200 1000}'+portal_css+'</style></head><body>'+portal_markup+'</body></html>'
(OUT/'portal-login-concept.html').write_text(portal_doc,encoding='utf-8')
(OUT/'design-notes.json').write_text(json.dumps({'pages':2,'portal_login':'Original branded HTML/CSS visual concept; marketing artwork only','screens':{'production':'ImageGen concept from prior revision','archive':'Existing demo case details and stage history','delivery':'User delivery schedule','figures':'User units summary report','accounts':'User account statement'},'footer':'Contact name, WhatsApp, QR, Korvion only'},indent=2),encoding='utf-8')
print(OUT/'solent-two-pages.html')
