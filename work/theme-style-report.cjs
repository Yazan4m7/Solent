/* Read-only final source audit. Vendor CSS and PDF document CSS are separate. */
const fs = require('fs'), postcss = require('postcss'), zlib = require('zlib');
const rows = [], colors = new Map();
for (const file of fs.readdirSync('resources/css/solent').filter(f => f.endsWith('.css'))) {
    const source = fs.readFileSync('resources/css/solent/' + file, 'utf8');
    const ast = postcss.parse(source); let rules = 0;
    ast.walkRules(() => rules++);
    ast.walkDecls(d => {
        for (const value of d.value.match(/#[a-f0-9]{3,8}\b|rgba?\([^)]*\)/gi) || []) {
            const item = colors.get(value) || { value, uses:0, files:[], example: d.parent.selector || d.prop };
            item.uses++; if (!item.files.includes(file)) item.files.push(file); colors.set(value, item);
        }
    });
    rows.push({file, rules, bytes:Buffer.byteLength(source)});
}
const report = {modules:rows, colors:[...colors.values()].sort((a,b)=>b.uses-a.uses)};
if (fs.existsSync('public/assets/css/solent-theme.css')) { const css = fs.readFileSync('public/assets/css/solent-theme.css'); report.bundle = {bytes:css.length,gzipBytes:zlib.gzipSync(css).length}; }
fs.writeFileSync('output/playwright/theme-style-report.json', JSON.stringify(report,null,2));
console.log(JSON.stringify({modules:rows, bundle:report.bundle, colors:report.colors.slice(0,25)},null,2));
