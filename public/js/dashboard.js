let currentUserRole = 'user';

function initDashboard() {
    checkSession()
        .then(user => {
            currentUserRole = user.role;
            document.getElementById('userName').textContent = user.name;
            document.getElementById('userRole').textContent = user.role;
            if (user.role === 'admin') {
                document.getElementById('adminPanel').classList.remove('hidden');
            } else {
                document.getElementById('reportPanel').classList.remove('hidden');
            }
            fetchAlerts();
            refreshIncidents();
            setInterval(fetchAlerts, 5000);
            setInterval(refreshIncidents, 12000);
        })
        .catch(() => {
            window.location = 'index.html';
        });
}

function refreshIncidents() {
    const filters = {
        type: document.getElementById('filterType') ?. value || '',
        severity: document.getElementById('filterSeverity') ?. value || '',
        status: document.getElementById('filterStatus') ?. value || ''
    };

    apiFetch('/incidents/get.php', filters)
        .then(response => {
            if (response.status === 'success') {
                renderIncidentTable(response.data.incidents);
            }
        });
}

function renderIncidentTable(incidents) {
    const body = document.getElementById('incidentTableBody');
    if (!body) return;
    body.innerHTML = '';

    incidents.forEach(item => {
        const canUpdate = currentUserRole === 'admin';
        const actionContent = canUpdate && item.status !== 'resolved' ?
            `<select onchange="updateIncidentStatus(${item.id}, this.value)"><option value="reported" ${item.status === 'reported' ? 'selected' : ''}>Reported</option><option value="investigating" ${item.status === 'investigating' ? 'selected' : ''}>Investigating</option><option value="resolved" ${item.status === 'resolved' ? 'selected' : ''}>Resolved</option></select>` :
            '-';

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.id}</td>
            <td>${item.title}</td>
            <td>${item.type}</td>
            <td>${item.severity}</td>
            <td>${item.risk_score}</td>
            <td>${item.status}</td>
            <td>${item.reporter}</td>
            <td>${item.created_at}</td>
            <td>${item.updated_at}</td>
            <td>${actionContent}</td>
        `;
        body.appendChild(row);
    });
}

function updateIncidentStatus(incidentId, status) {
    apiFetch('/incidents/update.php', { incident_id: incidentId, status })
        .then(response => {
            if (response.status === 'success') {
                refreshIncidents();
                showToast('Incident status updated');
            } else {
                showToast(response.message || 'Update failed');
            }
        });
}

function sendManualAlert(event) {
    event.preventDefault();
    const message = document.getElementById('manualAlert').value.trim();
    if (!message) {
        showToast('Enter an alert message first');
        return;
    }
    apiFetch('/alerts/send.php', { message })
        .then(response => {
            if (response.status === 'success') {
                document.getElementById('manualAlert').value = '';
                showToast('Alert sent');
                fetchAlerts();
            } else {
                showToast(response.message || 'Unable to send alert');
            }
        });
}

function showToast(message) {
    const toast = document.getElementById('toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}