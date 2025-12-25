self.addEventListener('install', event => 
  {
  self.skipWaiting();
});

self.addEventListener('activate', event =>
   {
  event.waitUntil(self.clients.claim());
});

/* Background notification check – every 1 minute */
setInterval(async () => {
  try {
    const res = await fetch('/meditrack/api_notifications.php');
    const data = await res.json();

    data.forEach(async n => {
      self.registration.showNotification(n.title, {
        body: n.body,
        icon: '/meditrack/assets/icon-192.png',
        badge: '/meditrack/assets/icon-192.png',
        vibrate: [200, 100, 200]
      });

      await fetch('/meditrack/api_mark_notified.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'id=${n.id}&type=${n.type}'
      });
    });
  } catch (e) {}
}, 60000);
