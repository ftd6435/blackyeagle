self.addEventListener('push', function (event) {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch (error) {
        // Some push services/browsers can deliver non-JSON payloads.
        payload = {};
    }

    // Support both generic (flat) and "declarative" payloads that nest under `notification`.
    const notification = (payload && payload.notification) ? payload.notification : payload;
    const data = (notification && notification.data) ? notification.data : (payload && payload.data) ? payload.data : {};
    const title = notification && notification.title ? notification.title : 'Nouveau message';

    const options = {
        body: notification && notification.body ? notification.body : '',
        icon: (notification && notification.icon) ? notification.icon : '/images/avatar.png',
        badge: (notification && notification.badge) ? notification.badge : '/images/favicon.png',
        tag: notification && notification.tag ? notification.tag : undefined,
        renotify: notification && typeof notification.renotify === 'boolean' ? notification.renotify : undefined,
        requireInteraction: notification && typeof notification.requireInteraction === 'boolean' ? notification.requireInteraction : undefined,
        data: data || {},
        actions: (notification && notification.actions) ? notification.actions : [],
    };

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            // Only show a system notification when the app is not actively visible.
            const hasVisibleClient = clientList.some(function (client) {
                return client && client.visibilityState === 'visible';
            });

            if (hasVisibleClient) {
                return;
            }

            return self.registration.showNotification(title, options);
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const action = event.action || '';
    const targetUrl = event.notification.data && event.notification.data.url ? event.notification.data.url : '/chat';

    // Default behavior: open/focus the chat page to the target URL.
    if (action === '' || action === 'open_chat') {
        event.waitUntil(
            clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
                for (let i = 0; i < clientList.length; i++) {
                    const client = clientList[i];

                    if (client && 'focus' in client) {
                        // Prefer reusing an existing app tab.
                        if (client.url && client.url.includes('/chat')) {
                            client.navigate(targetUrl);
                            return client.focus();
                        }
                    }
                }

                if (clients.openWindow) {
                    return clients.openWindow(targetUrl);
                }
            })
        );
    }
});
