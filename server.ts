import { spawn } from 'child_process';
import path from 'path';

console.log('Starting PHP Built-in Server on port 3000...');

const phpServer = spawn('php', ['-S', '0.0.0.0:3000', '-t', process.cwd()], {
  stdio: 'inherit'
});

phpServer.on('error', (err) => {
  console.error('Failed to start PHP server:', err);
});

phpServer.on('close', (code) => {
  console.log(`PHP server process exited with code ${code}`);
});
