// service-worker.js
self.addEventListener('push', function(event) {
  let data = {};
  try { data = event.data.json(); } catch(e) { data = { title: '💋 You have a kiss!', body: 'Open to see who sent it.' }; }

  const title = data.title || '💋 You have a kiss!';
  const options = {
    body: data.body || '',
    icon: data.icon || '/icon-maskable.png',
    badge: data.badge || '/kiss-icon.png',
    data: data.url || '/',
    vibrate: [100, 50, 100],
    requireInteraction: false
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function(event) {
  event.notification.close();
  let url = '/';
  if (event.notification && event.notification.data) url = event.notification.data;
  event.waitUntil(clients.matchAll({ type: 'window' }).then(windowClients => {
    for (let i = 0; i < windowClients.length; i++) {
      const client = windowClients[i];
      if (client.url === url && 'focus' in client) return client.focus();
    }
    if (clients.openWindow) return clients.openWindow(url);
  }));
});
