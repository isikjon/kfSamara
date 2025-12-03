const CACHE_NAME = 'kfsamara-v3';

const PRECACHE = [
    '/',
    '/css/main.css',
    '/css/phones.css',
    '/css/pwa.css',
    '/js/main.js',
    '/js/pwa.js',
    '/images/pwa/icon-192x192.png',
    '/images/pwa/icon-512x512.png',
    '/manifest.json'
];

// Установка Service Worker
self.addEventListener('install', e => {
    console.log('Service Worker: Установка');
    e.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Service Worker: Кэширование файлов');
                return cache.addAll(PRECACHE);
            })
            .then(() => self.skipWaiting())
            .catch(err => console.error('Service Worker: Ошибка кэширования', err))
    );
});

// Активация Service Worker
self.addEventListener('activate', e => {
    console.log('Service Worker: Активация');
    e.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys.filter(k => k !== CACHE_NAME).map(k => {
                    console.log('Service Worker: Удаление старого кэша', k);
                    return caches.delete(k);
                })
            ))
            .then(() => self.clients.claim())
    );
});

// Обработка запросов
self.addEventListener('fetch', e => {
    const url = new URL(e.request.url);
    
    // Игнорируем не-GET запросы
    if (e.request.method !== 'GET') return;
    
    // Игнорируем расширения браузера
    if (url.protocol === 'chrome-extension:') return;
    
    // Игнорируем внешние ресурсы
    if (url.origin !== location.origin) return;
    
    // Игнорируем API запросы
    if (url.pathname.startsWith('/api/')) return;

    e.respondWith(
        caches.match(e.request)
            .then(cached => {
                if (cached) {
                    return cached;
                }
                
                return fetch(e.request)
                    .then(response => {
                        // Кэшируем только успешные ответы
                        if (response.ok && response.status === 200) {
                            const clone = response.clone();
                            caches.open(CACHE_NAME).then(cache => {
                                cache.put(e.request, clone);
                            });
                        }
                        return response;
                    })
                    .catch(() => {
                        // При ошибке сети возвращаем главную страницу
                        return caches.match('/');
                    });
            })
    );
});
