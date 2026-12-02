import express from 'express';
import { spawn } from 'child_process';
import http from 'http';

const app = express();
const PORT = 3000;
const PHP_PORT = 3001;

console.log(`Starting PHP built-in server (/usr/bin/php8.2) on port ${PHP_PORT}...`);
const phpProcess = spawn('/usr/bin/php8.2', ['-S', `127.0.0.1:${PHP_PORT}`, '-t', process.cwd()], {
  stdio: 'inherit'
});

phpProcess.on('error', (err) => {
  console.error('Failed to start PHP server:', err);
});

// Express proxy to PHP server
app.use((req, res) => {
  const options = {
    hostname: '127.0.0.1',
    port: PHP_PORT,
    path: req.url,
    method: req.method,
    headers: req.headers
  };

  const proxyReq = http.request(options, (proxyRes) => {
    res.writeHead(proxyRes.statusCode || 500, proxyRes.headers);
    proxyRes.pipe(res, { end: true });
  });

  proxyReq.on('error', (err) => {
    res.status(502).send('PHP Server Error: ' + err.message);
  });

  req.pipe(proxyReq, { end: true });
});

app.listen(PORT, '0.0.0.0', () => {
  console.log(`Express bridge server running on http://0.0.0.0:${PORT}`);
});
