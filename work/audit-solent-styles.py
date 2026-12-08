"""Read-only inventory for the local restyle; ignores vendored/archived templates."""
import json, re
from pathlib import Path
ROOT = Path(__file__).resolve().parents[1]
view_roots = [ROOT / 'resources/views', *sorted((ROOT / 'app/Modules').glob('*/Resources/views'))]
views = {}
for base in view_roots:
    for path in base.rglob('*.blade.php'):
        if any(part in {'archive', 'assets', 'n', 'oldLayout'} for part in path.parts):
            continue
        key = str(path.relative_to(base)).replace('\\', '.').replace('/', '.')[:-10]
        views[key] = path
        if 'Modules' in base.parts:
            views[base.parts[base.parts.index('Modules') + 1].lower() + '::' + key] = path
direct = set()
for folder in ['app/Http/Controllers', 'app/Modules', 'routes']:
    for path in (ROOT / folder).rglob('*.php'):
        if '/Resources/' in path.as_posix(): continue
        source = path.read_text(encoding='utf-8-sig')
        direct.update(re.findall(r'(?:view|View::make)\(\s*[\'"]([^\'"]+)', source))
active = {views[name] for name in direct if name in views}
# Auth handlers select their views internally. Dynamic board/dialog branches need both forms.
for name in ['auth.login', 'auth.platform-login', 'auth.passwords.email', 'auth.passwords.reset',
             'auth.passwords.confirm', 'auth.verify', 'generic.emp-cases', 'generic.emp-cases-v2',
             'cases.production-control-v2', 'cases.admin-dashboardv2', 'cases.edit-case',
             'cases.view-edit-case', 'cases.viewOnly', 'generic.screen', 'generic.screenThreeColumns',
             'generic.screenFourBoxes1Column', 'generic.defaultScreen']:
    if name in views: active.add(views[name])
pending = list(active)
while pending:
    path = pending.pop()
    source = path.read_text(encoding='utf-8-sig')
    for name in re.findall(r'@(?:extends|include|includeIf|includeWhen)\(\s*[\'"]([^\'"]+)', source):
        target = views.get(name)
        if target and target not in active:
            active.add(target); pending.append(target)
rows = []
for path in sorted(set(views.values())):
    source = path.read_text(encoding='utf-8-sig')
    blocks = re.findall(r'<style\b[^>]*>([\s\S]*?)</style>', source, re.I)
    rows.append({'file': path.relative_to(ROOT).as_posix(), 'active_candidate': path in active,
                 'style_blocks': len(blocks), 'css_lines': sum(block.count('\n') for block in blocks),
                 'dynamic_style_blocks': sum(bool(re.search(r'{{|{!!|@if|@foreach|@php', re.sub(r'{{--[\s\S]*?--}}', '', block))) for block in blocks),
                 'stylesheets': re.findall(r'<link\b[^>]*href="([^"\n]+\.css[^"\n]*)"', source),
                 'inline_styles': len(re.findall(r'\bstyle\s*=', source))})
(ROOT / 'output/playwright/style-inventory.json').write_text(json.dumps(rows, indent=2), encoding='utf-8')
print('Candidate reachable templates:', len(active), 'of', len(rows))
print('Stylesheet source blocks (largest first):')
for row in sorted((row for row in rows if row['active_candidate'] and row['style_blocks']), key=lambda row: -row['css_lines']):
    print(row['css_lines'], 'dynamic='+str(row['dynamic_style_blocks']), row['file'])
