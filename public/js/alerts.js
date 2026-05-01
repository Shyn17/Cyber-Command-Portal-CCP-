function fetchAlerts() {
    apiFetch('/alerts/fetch.php', { limit: 10 })
        .then(res => {
            if (res.status !== 'success') {
                return;
            }
            const container = document.getElementById('alerts');
            if (!container) {
                return;
            }
            container.innerHTML = '';
            res.data.alerts.forEach(alert => {
                const row = document.createElement('div');
                row.className = 'alert-card';
                row.innerHTML = `<strong>${alert.is_manual ? 'Manual Alert' : 'System Alert'}</strong> <span>${alert.created_at}</span><p>${alert.message}</p>`;
                container.appendChild(row);
            });
        });
}

setInterval(() => {
    if (document.getElementById('alerts')) {
        fetchAlerts();
    }
}, 5000);