function reportIncident() {
    const data = {
        title: document.getElementById('title').value.trim(),
        description: document.getElementById('description').value.trim(),
        type: document.getElementById('type').value
    };

    if (!data.title || !data.description) {
        alert('Title and description are required.');
        return;
    }

    apiFetch('/incidents/report.php', data)
        .then(res => {
            if (res.status === 'success') {
                alert(`Incident reported. Severity: ${res.data.severity} (Risk: ${res.data.risk_score})`);
                document.getElementById('reportForm') ?.reset();
            } else {
                alert(res.message || 'Unable to report incident');
            }
        });
}

function fetchIncidents(filters = {}) {
    return apiFetch('/incidents/get.php', filters)
        .then(res => {
            if (res.status === 'success') {
                return res.data.incidents || [];
            }
            return [];
        });
}

function loadIncidents() {
    if (!document.getElementById('incidentTableBody')) {
        return;
    }
    const filters = {
        type: document.getElementById('filterType') ?.value || '',
        severity: document.getElementById('filterSeverity') ?.value || '',
        status: document.getElementById('filterStatus') ?.value || ''
    };

    fetchIncidents(filters).then(incidents => {
                const body = document.getElementById('incidentTableBody');
                body.innerHTML = '';
                incidents.forEach(item => {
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
                <td>${item.status === 'resolved' ? '-' : `<select onchange="updateIncidentStatus(${item.id}, this.value)"><option value="reported" ${item.status === 'reported' ? 'selected' : ''}>Reported</option><option value="investigating" ${item.status === 'investigating' ? 'selected' : ''}>Investigating</option><option value="resolved" ${item.status === 'resolved' ? 'selected' : ''}>Resolved</option></select>`}</td>
            `;
            body.appendChild(row);
        });
    });
}

function updateIncidentStatus(incidentId, status) {
    apiFetch('/incidents/update.php', { incident_id: incidentId, status })
        .then(res => {
            if (res.status === 'success') {
                loadIncidents();
            } else {
                alert(res.message || 'Unable to update incident status');
            }
        });
}

setInterval(() => {
    if (document.getElementById('incidentTableBody')) {
        loadIncidents();
    }
}, 12000);