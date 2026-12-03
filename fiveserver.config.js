import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.dirname(fileURLToPath(import.meta.url));
const pagesDir = path.join(root, 'pages');

function pageFile(page) {
  return path.join(pagesDir, `${page === 'dashboard' ? 'index' : page}.php`);
}

function redirect(res, location, query = '') {
  res.statusCode = 301;
  res.setHeader('Location', `${location}${query}`);
  res.end();
}

export default {
  php: 'C:\\xampp\\php\\php.exe',
  open: '/login',
  root: './',
  withExtension: 'avoid',
  middleware: [
    (req, res, next) => {
      const parsed = new URL(req.url, 'http://localhost');
      const pathname = decodeURIComponent(parsed.pathname);
      const query = parsed.search;

      // Normalisasi trailing slash.
      if (pathname !== '/' && pathname.endsWith('/')) {
        return redirect(res, pathname.replace(/\/+$/, ''), query);
      }

      // Root selalu ke login.
      if (pathname === '/') {
        res.statusCode = 302;
        res.setHeader('Location', '/login');
        return res.end();
      }

      // Logout selalu kembali ke login.
      if (pathname === '/logout') {
        res.statusCode = 302;
        res.setHeader('Location', '/login');
        return res.end();
      }

      // Alias lama index/dashboard.
      if (['/index', '/index.html', '/index.php', '/pages/index.html', '/pages/index.php'].includes(pathname)) {
        return redirect(res, '/dashboard', query);
      }

      // URL lama .html dan akses langsung file .php -> clean URL.
      const legacy = pathname.match(/^\/(?:pages\/)?([A-Za-z0-9_-]+)\.(?:html|php)$/);
      if (legacy) {
        const page = legacy[1].toLowerCase() === 'index' ? 'dashboard' : legacy[1];
        return redirect(res, `/${page}`, query);
      }

      // Clean URL -> file PHP di folder pages.
      const clean = pathname.match(/^\/([A-Za-z0-9_-]+)$/);
      if (clean) {
        const target = pageFile(clean[1]);
        if (fs.existsSync(target)) {
          req.url = `/pages/${path.basename(target)}${query}`;
          return next();
        }
      }

      next();
    }
  ]
};
