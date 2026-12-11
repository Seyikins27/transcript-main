self.addEventListener('push', function (event) {
    let data = {
        title: 'Babcock University Transcript Portal',
        body: 'You have a new update on your transcript portal.',
        url: '/portal',
        icon: '/assets/images/favicon.png',
        tag: 'transcript-portal'
    };

    if (event.data) {
        try {
            const parsed = event.data.json();
            data = Object.assign(data, parsed);
        } catch (e) {
            data.body = event.data.text();
        }
    }

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: data.icon || '/assets/images/favicon.png',
            badge: '/assets/images/favicon.png',
            tag: data.tag || 'transcript-portal',
            data: { url: data.url || '/portal' }
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) || '/portal';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (windowClients) {
            for (let i = 0; i < windowClients.length; i++) {
                const client = windowClients[i];
                if (client.url.includes(targetUrl) && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
