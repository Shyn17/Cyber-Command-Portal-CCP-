function initReportPage() {
    checkSession()
        .then(user => {
            document.getElementById('reportUser').textContent = user.name;
            fetchAlerts();
        })
        .catch(() => {
            window.location = 'index.html';
        });
}

function showReportMessage(message) {
    const notice = document.getElementById('reportMessage');
    if (!notice) return;
    notice.textContent = message;
    notice.classList.add('visible');
    setTimeout(() => notice.classList.remove('visible'), 3000);
}

function submitReport(event) {
    event.preventDefault();
    reportIncident();
}