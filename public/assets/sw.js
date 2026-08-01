self.addEventListener('install', e => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(self.clients.claim()));
self.addEventListener('fetch', e => {
    // Simple offline cache for static assets
    if (e.request.method === 'GET' && e.request.url.includes('/ems/public/assets/')) {
        e.respondWith(caches.open('sm-assets').then(c => c.match(e.request).then(r => r || fetch(e.request).then(resp => { c.put(e.request, resp.clone()); return resp; }))));
    }
});
