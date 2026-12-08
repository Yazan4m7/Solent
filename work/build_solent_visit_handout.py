from pathlib import Path
import base64
from PIL import Image
from reportlab.graphics.barcode.qr import QrCodeWidget
from reportlab.graphics.shapes import Drawing
from reportlab.graphics import renderSVG

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'output/pdf/solent-visit'
OUT.mkdir(parents=True, exist_ok=True)

def data(path, mime):
    return 'data:' + mime + ';base64,' + base64.b64encode(Path(path).read_bytes()).decode()

# Crop the existing demo screenshot without altering the interface or its records.
screen = Image.open(ROOT / 'output/pdf/assets/screens/02.png')
screen.crop((635, 10, 1239, 220)).save(OUT / 'monitor-demo.png')
widget = QrCodeWidget('https://wa.me/962788160099', barLevel='M', barBorder=4)
box = widget.getBounds()
qr = Drawing(box[2], box[3])
qr.add(widget)
renderSVG.drawToFile(qr, str(OUT / 'whatsapp.svg'))

solent = data(r'C:\Users\Yazan\Desktop\Projects\Solent\logo\solent_h_png.png', 'image/png')
korvion = data(r'C:\Users\Yazan\Desktop\Projects\Korvion\logo\Untitled-1-01-01.png', 'image/png')
font = data(ROOT / 'output/pdf/assets/Cairo-VariableFont.ttf', 'font/ttf')
shot = data(OUT / 'monitor-demo.png', 'image/png')
qrcode = data(OUT / 'whatsapp.svg', 'image/svg+xml')

html = '''<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>Solent | إدارة مختبرات الأسنان</title>
<style>
@font-face{font-family:Cairo;src:url(FONT);font-weight:200 1000}
@page{size:A4;margin:0}
*{box-sizing:border-box}body{margin:0;background:#e9eded;color:#142e3a;font-family:Cairo,Arial,sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.page{width:210mm;height:297mm;background:white;padding:12mm 13mm 10mm;margin:0 auto;position:relative;overflow:hidden}
.top{display:flex;align-items:center;justify-content:space-between;height:14mm;margin-bottom:5mm}
.solent{width:45mm;filter:brightness(0);display:block}.brand-note{text-align:left;font-size:9pt;color:#526670;line-height:1.6}.brand-note b{color:#13857f;font-weight:800;letter-spacing:1px;font-size:8pt}
h1{font-size:27pt;line-height:1.45;margin:0 0 2.5mm;font-weight:850;letter-spacing:-.5px}h1 span{color:#13857f}
.intro{font-size:10.6pt;margin:0 0 5mm;line-height:1.8;color:#526670}
.questions{border-top:1px solid #d5e3e3;border-bottom:1px solid #d5e3e3;padding:3mm 0;display:flex;gap:4mm;margin-bottom:5mm}
.question{flex:1;font-size:9.1pt;line-height:1.9;position:relative;padding-right:4.5mm}.question:before{content:'؟';position:absolute;right:0;color:#13857f;font-size:14pt;font-weight:800;top:-1.2mm}
.section-label{font-size:12pt;font-weight:800;line-height:1.5;margin:0 0 2.5mm}.section-label small{font-size:8pt;color:#70818a;font-weight:500;float:left;margin-top:1.5mm}
.figure{border:1px solid #d5e3e3;border-radius:4mm;background:#f5f9f9;padding:4mm 4mm 3mm;margin-bottom:4.5mm;position:relative}
.figure-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:2mm;font-size:9.5pt;font-weight:700}.figure-top span{font-size:7.8pt;font-weight:500;color:#6a7e86}
.screen{display:block;width:100%;border-radius:2mm;border:1px solid #e0e3ee}
.annotations{display:flex;justify-content:space-between;gap:2mm;margin-top:3mm;direction:rtl}
.annotation{font-size:8.5pt;line-height:1.6;display:flex;align-items:center;gap:1.5mm}.annotation b{background:#13857f;color:white;width:5mm;height:5mm;text-align:center;line-height:5mm;border-radius:50%;font-family:Arial;font-size:8pt}
.pin{position:absolute;display:block;width:5mm;height:5mm;border:1px solid white;border-radius:50%;background:#13857f;color:white;font-family:Arial;font-size:8pt;font-weight:700;line-height:4.5mm;text-align:center;box-shadow:0 0 0 .6mm #13857f45}
.pin.one{left:24mm;top:16.6mm}.pin.two{left:110mm;top:39mm}.pin.three{left:167mm;top:39mm}
.benefits{display:grid;grid-template-columns:1fr 1fr;gap:3mm 7mm;margin-bottom:5mm}
.benefit{padding-right:3mm;border-right:2px solid #99c8c4}.benefit strong{font-size:10pt;display:block;font-weight:800;line-height:1.5}.benefit p{font-size:8.5pt;color:#526670;margin:1mm 0 0;line-height:1.7}
.contact{border-radius:4mm;background:#142e3a;color:white;padding:4mm;display:flex;gap:5mm;align-items:center}
.contact-main{flex:1}.contact h2{font-size:13pt;line-height:1.6;margin:0;font-weight:800}.contact .sub{font-size:9pt;line-height:1.8;color:#d9e7e8;margin:1mm 0 3mm}
.person{font-family:Arial,sans-serif;font-size:10.5pt;font-weight:700;direction:ltr;text-align:right;margin-bottom:1.8mm}.phone{display:inline-block;font-family:Arial,sans-serif;font-size:19pt;letter-spacing:.3px;direction:ltr;font-weight:700;color:white;text-decoration:none;line-height:1.2}.whatsapp-label{font-size:7.5pt;color:#b1d9d4;margin-top:1mm}
.qrbox{width:28mm;flex:none;text-align:center}.qrbox img{display:block;width:28mm;height:28mm;background:white;border-radius:1.5mm}.qrbox p{font-size:7pt;margin:1mm 0 0;color:#d9e7e8;line-height:1.5}
.footer{display:flex;justify-content:space-between;align-items:center;margin-top:3mm;font-size:7.6pt;color:#70818a}.footer img{width:28mm;display:block}
@media screen{.page{margin:16px auto;box-shadow:0 5px 35px #142e3a22}}
</style></head><body><main class="page">
<header class="top"><img class="solent" src="SOLENT" alt="Solent"><div class="brand-note"><b>إدارة مختبرات الأسنان</b><br>من استلام الحالة لحد التسليم</div></header>
<h1>اعرف كل حالة وين وصلت،<br><span>ومتى لازم تتسلّم.</span></h1>
<p class="intro">برنامج لإدارة ومتابعة شغل مختبرات الأسنان، يجمع تفاصيل الحالات ومراحل الشغل ومواعيد التسليم بمكان واحد.</p>
<div class="questions"><div class="question">بتحتاج تسأل أكثر من موظف<br>لتعرف وين وصلت الحالة؟</div><div class="question">بتتعب بمتابعة<br>مواعيد التسليم؟</div><div class="question">تفاصيل الحالات موزّعة<br>بين الورق والواتساب؟</div></div>
<h2 class="section-label">شوف الشغل قدّامك بوضوح <small>لقطة حقيقية من البرنامج • بيانات تجريبية</small></h2>
<section class="figure"><div class="figure-top">متابعة الحالات حسب مرحلة الإنتاج <span>مثال: مرحلة التفريز (Milling)</span></div>
<img class="screen" src="SHOT" alt="لقطة فعلية من مرحلة التفريز ببيانات تجريبية"><i class="pin one">1</i><i class="pin two">2</i><i class="pin three">3</i>
<div class="annotations"><div class="annotation"><b>1</b> المرحلة الحالية</div><div class="annotation"><b>2</b> موعد التسليم</div><div class="annotation"><b>3</b> الموظف المسؤول</div></div></section>
<section class="benefits"><div class="benefit"><strong>متابعة الحالات</strong><p>تعرف شو وصل وشو لسه قيد الشغل.</p></div><div class="benefit"><strong>تنظيم التسليم</strong><p>تشوف الحالات المطلوبة ومواعيدها.</p></div><div class="benefit"><strong>توزيع الشغل</strong><p>كل موظف يعرف المطلوب منه.</p></div><div class="benefit"><strong>تفاصيل بمكان واحد</strong><p>ترجع لمعلومات الحالة بسهولة.</p></div></section>
<section class="contact"><div class="contact-main"><h2>خلّينا نفرجيك كيف بناسب شغل مختبرك</h2><p class="sub">عرض مختصر للبرنامج، بدون أي التزام بالشراء.</p><div class="person">Yazan Mohammad Shratih</div><a class="phone" href="https://wa.me/962788160099">+962 788 16 0099</a><div class="whatsapp-label">اتصل أو ابعتلنا على واتساب</div></div><a class="qrbox" href="https://wa.me/962788160099"><img src="QR" alt="امسح للتواصل على واتساب"><p>امسح الرمز وابدأ المحادثة</p></a></section>
<footer class="footer"><span>Solent من شركة Korvion</span><img src="KORVION" alt="KORVION"></footer>
</main></body></html>'''
html=html.replace('url(FONT)', 'url('+font+')')
for key, value in [('SOLENT',solent),('KORVION',korvion),('SHOT',shot),('QR',qrcode)]:
    html=html.replace('src="'+key+'"','src="'+value+'"')
(OUT/'solent-visit-a4.html').write_text(html,encoding='utf-8')
print(OUT/'solent-visit-a4.html')
