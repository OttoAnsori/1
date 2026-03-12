// Nama cache penyimpanan
const CACHE_NAME = 'dinsos-pwa-v1';

// Saat pertama kali diinstall
self.addEventListener('install', event => {
    console.log('Service Worker: Terinstall!');
    self.skipWaiting();
});

// Menjaga agar aplikasi tetap hidup saat offline (syarat PWA)
self.addEventListener('fetch', event => {
    event.respondWith(
        fetch(event.request).catch(() => {
            return new Response('Anda sedang offline. Silakan periksa koneksi internet Anda.');
        })
    );
});