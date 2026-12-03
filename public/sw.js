self.addEventListener('push', (event) => {
    let payload = {};
    try {
        payload = event.data ? event.data.json() : {};
    } catch {
        payload = { body: event.data?.text() || '' };
    }

    event.waitUntil(self.registration.showNotification(payload.title || 'Safar Umroh', {
        body: payload.body || 'Ada informasi terbaru.',
        icon: '/favicon.svg',
        badge: '/favicon.svg',
        data: { url: payload.url || '/dashboard', campaignId: payload.campaign_id || null, responseToken: payload.response_token || null },
        ...(payload.response_token ? { actions: [
            { action: 'attending', title: 'Bisa hadir' },
            { action: 'not_attending', title: 'Tidak bisa' },
        ] } : {}),
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const data = event.notification.data || {};
    const responseAction = ['attending', 'not_attending'].includes(event.action) ? event.action : null;
    const responseUrl = data.responseToken
        ? `/notifikasi/konfirmasi/${data.responseToken}${responseAction ? `?jawaban=${responseAction}` : ''}`
        : data.campaignId
            ? `/notifikasi/${data.campaignId}/konfirmasi${responseAction ? `?jawaban=${responseAction}` : ''}`
        : null;
    const targetUrl = new URL(responseUrl || data.url || '/dashboard', self.location.origin).href;
    event.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
        const existing = clients.find((client) => client.url.startsWith(self.location.origin));
        return existing ? existing.navigate(targetUrl).then(() => existing.focus()) : self.clients.openWindow(targetUrl);
    }));
});
