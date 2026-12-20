import react from '@vitejs/plugin-react';
import { defineConfig } from 'vite';

export default defineConfig({
  plugins: [react()],
  server: {
    host: '0.0.0.0',
    port: 5173,
    // Браузерные тесты в compose обращаются к серверу по имени сервиса.
    allowedHosts: ['guest.test'],
    // Тот же адрес для страниц и API: cookie сессии работает без CORS.
    proxy: { '/api': process.env.API_PROXY_TARGET ?? 'http://localhost:8081' },
  },
});
