/* Build a documentation artifact from read-only source/browser audit results.
 * Does not execute routes or change application files/business records. */
const fs = require('fs');
const read = name => JSON.parse(fs.readFileSync(name, 'utf8').replace(/^\uFEFF/, ''));
const inventory = read('output/playwright/style-inventory.json');
const routes = read('output/playwright/restyle-routes.json');
const catalog = read('docs/solent-theme-sources.json');
const browser = read('output/playwright/full-browser.json');
const documents = read('output/playwright/print-browser.json');
const fixtureLog = fs.readFileSync('output/playwright/extra-layouts.log', 'utf8');
const fixtureResult = fixtureLog.match(/### Result\s*([\s\S]*?)(?=\n###|$)/);
if (!fixtureResult) throw new Error('Fixture result not found');
const fixtures = JSON.parse(fixtureResult[1]);
fs.writeFileSync('output/playwright/extra-layouts.json', JSON.stringify(fixtures, null, 2));
const owners = new Map(catalog.map(entry => [entry.source, entry]));
const code = value => '`' + String(value).replace(/\|/g, '\\|') + '`';
const area = row => {
 const module = row.file.match(/^app\/Modules\/([^/]+)/)?.[1];
 if(module) return module;
 const folder = row.file.replace('resources/views/', '').split('/')[0];
 return {layouts:'Shared layouts',layout:'Older shared layouts',auth:'Authentication',errors:'Status and recovery',system:'Platform administration',components:'Shared components',partials:'Shared partials',generic:'Shared feature templates'}[folder] || 'Root screens';
};
const lines = [
 '# Solent theme screen and route inventory', '',
 'Generated on 2026-10-13 from the local source audit, installed routes and browser evidence.', '',
 `The source scan contains **${inventory.length} templates**, of which **${inventory.filter(r=>r.active_candidate).length}** have controller/auth/layout references. These references are candidates, not proof that a route is reachable under a particular guard or role. Archive, oldLayout, n and vendored template folders are excluded.`, '',
 'Installed routes include API endpoints, helpers and writes. Even a GET route can mutate data; this inventory does not authorize executing it. The browser scripts use an explicit whitelist of presentation routes.', '',
 '## Authenticated main-screen evidence', '',
 '| Screen | HTTP status | Widths | Overflow |', '| --- | --- | --- | --- |',
];
for (const screen of new Set(browser.map(r=>r.screen))) {
 const rows = browser.filter(r=>r.screen===screen);
 lines.push(`| ${screen} | ${[...new Set(rows.map(r=>r.status))].join(', ')} | ${rows.map(r=>r.width || 'unverified').join(' / ')} | ${rows.some(r=>r.overflow || r.verified===false)?'Needs attention':'None detected'} |`);
}
lines.push('', '## Additional financial documents', '', '| Screen | Widths | Result |', '| --- | --- | --- |');
for (const name of new Set(documents.map(r=>r.name))) {
 const rows = documents.filter(r=>r.name===name && !r.print);
 lines.push(`| ${name} | ${rows.map(r=>r.width).join(' / ')} | ${rows.every(r=>r.status===200 && !r.overflow && r.verified!==false)?'Authenticated; no document overflow':'Needs attention'} |`);
}
lines.push('', '## Presentation fixtures', '', 'These verify layout only. They do not prove alternate-role authentication, permissions, email delivery, tenant provisioning or business persistence.', '',
 '| Fixture | Widths | Overflow |', '| --- | --- | --- |');
for (const screen of new Set(fixtures.map(r=>r.screen))) {
 const rows=fixtures.filter(r=>r.screen===screen);
 lines.push(`| ${screen} | ${rows.map(r=>r.width).join(' / ')} | ${rows.some(r=>r.overflow)?'Needs attention':'None detected'} |`);
}
const areas = [...new Set(inventory.map(area))].sort();
for (const group of areas) {
 lines.push('', '## Source area: '+group, '', '| Template | Source reachability | Feature CSS owner |', '| --- | --- | --- |');
 for(const row of inventory.filter(r=>area(r)===group)) {
  const owner=owners.get(row.file);
  let reach=row.active_candidate?'Source-referenced candidate':'Unreferenced / legacy candidate';
  if(row.file==='resources/views/layouts/navbars/navs/auth.blade.php')reach='Inactive old navbar branch';
  if(row.file.includes('Documentation/'))reach='Document output; independent PDF styling';
  lines.push(`| ${code(row.file)} | ${reach} | ${owner?.module?code('resources/css/solent/'+owner.module+'.css'):'Shared theme / no extracted feature block'} |`);
 }
}
lines.push('', '## Installed application routes', '',
 'Route presence alone does not demonstrate current UI reachability. Guard/role checks, data-dependent redirects, inaccessible IDs and mutation endpoints are preserved in this snapshot. Framework/debug routes are omitted below.', '',
 '| Method | URI | Name | Handler | Middleware |', '| --- | --- | --- | --- | --- |');
const appRoutes = routes.filter(r=>!r.uri.startsWith('_debugbar/') && !r.uri.startsWith('sanctum/'));
for(const r of appRoutes) lines.push(`| ${code(r.method)} | ${code(r.uri)} | ${code(r.name || '')} | ${code(r.action)} | ${code(r.middleware.join(', '))} |`);
lines.push('', '## Explicit limits', '',
 '- No installed /profile route; the corresponding template was not counted as an authenticated screen.',
 '- Existing administrator credentials were used for main-screen browser checks. Separate client, platform and driver guard sessions were not supplied.',
 '- Empty datasets and zero dashboard values provide layout evidence, not proof of report totals or workflow calculations.',
 '- User edit used existing ID 53. The financial document used existing invoice 16179; case 15577 has no invoice and redirects.',
 '- Business writes, assignments, financial updates, provisioning and email actions were not submitted.',
 '- See solent-theme-migration.md for test results, compatibility risks and operational sign-off requirements.', '');
fs.writeFileSync('docs/solent-theme-screen-inventory.md', lines.join('\n'));
console.log(JSON.stringify({templates:inventory.length,sourceCandidates:inventory.filter(r=>r.active_candidate).length,installedApplicationRoutes:appRoutes.length,authenticatedScreens:new Set(browser.map(r=>r.screen)).size,mainChecks:browser.length,documentChecks:documents.filter(r=>!r.print).length,fixtureChecks:fixtures.length,overflow:[...browser,...documents,...fixtures].filter(r=>r.overflow).length,catalogTemplates:catalog.filter(r=>r.scope).length,retiredAssets:catalog.filter(r=>r.retired).length}));
