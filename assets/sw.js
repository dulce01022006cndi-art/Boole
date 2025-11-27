const cacheName = 'gaming-boole-v1';
const assets = [
    './',
    './index.php',
    './posts.php',
    './login.php',
    './register.php',
    './profile.php',
    './assets/css/styles.css',
    './assets/js/app.js',
    './assets/images/logo-400x400.png',
    './assets/images/faccion-32x32.png'
];

self.addEventListener('install', e=>{
    e.waitUntil(
        caches.open(cacheName).then(cache=>cache.addAll(assets))
    );
});

self.addEventListener('fetch', e=>{
    e.respondWith(
        caches.match(e.request).then(response=>response || fetch(e.request))
    );
});