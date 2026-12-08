const http = require('http');
const fs = require('fs');
const path = require('path');
const root = path.resolve(__dirname, '../..');
const publicRoot = path.join(root, 'public');
http.createServer((req, res) => {
  const pathname = new URL(req.url, 'http://127.0.0.1').pathname;
  const fixtures = {'/tenant-colors':'tenant-colors.html', '/tenant-color-probe':'tenant-color-probe.html'};
  if (pathname === '/' || pathname === '/operations-dashboard' || fixtures[pathname]) {
    res.setHeader('Content-Type', 'text/html; charset=utf-8');
    res.end(fs.readFileSync(path.join(__dirname, 'fixtures', fixtures[pathname] || 'operations.html'), 'utf8').replaceAll('http://solent.test', 'http://127.0.0.1:8991'));
    return;
  }
  const file = path.resolve(publicRoot, '.' + decodeURIComponent(pathname));
  if (!file.startsWith(publicRoot + path.sep) || !fs.existsSync(file) || !fs.statSync(file).isFile() || !/\.(css|js|png|jpg|jpeg|gif|svg|webp|woff2?|ttf|ico)$/i.test(file)) {
    res.writeHead(404); res.end(); return;
  }
  const mime = {'.css':'text/css', '.js':'application/javascript', '.svg':'image/svg+xml', '.woff2':'font/woff2'};
  res.setHeader('Content-Type', mime[path.extname(file)] || 'application/octet-stream');
  fs.createReadStream(file).pipe(res);
}).listen(8991, '127.0.0.1');
