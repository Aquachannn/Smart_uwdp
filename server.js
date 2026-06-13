// server.js (ESM)
import https from 'https';
import fs from 'fs';
import path from 'path';
import express from 'express';
import { createProxyMiddleware } from 'http-proxy-middleware';

const app = express();
const distPath = path.resolve('./dist');
const isDev = process.env.NODE_ENV === 'development' || process.argv.includes('--dev');

// Proxy PHP endpoints BEFORE static middleware (with path rewriting)
app.use('/php-source', createProxyMiddleware({
  target: 'http://127.0.0.1:8000',
  changeOrigin: true,
  secure: false,
  pathRewrite: {
    '^/php-source': '' // Strip the /php-source prefix for the PHP server
  },
  logLevel: 'debug'
}));

if (isDev) {
  console.log('Running in Development mode. Proxying frontend requests to Vite dev server (port 3000)...');
  // Proxy all frontend requests to Vite Dev Server
  app.use('/', createProxyMiddleware({
    target: 'http://127.0.0.1:3000',
    changeOrigin: true,
    ws: true, // Support WebSockets for Vite HMR
    logLevel: 'warn'
  }));
} else {
  console.log('Running in Production mode. Serving static frontend from dist/...');
  // Serve static frontend
  app.use(express.static(distPath));

  // SPA fallback
  app.get('*', (req, res) => {
    res.sendFile(path.join(distPath, 'index.html'));
  });
}

https.createServer({
  key: fs.readFileSync('server.key'),
  cert: fs.readFileSync('server.crt')
}, app).listen(8443, '0.0.0.0', () => {
  console.log('HTTPS server + proxy running at https://localhost:8443 (accessible from other devices on local network)');
});
