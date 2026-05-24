document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href*="/logout"]');
    if (!link) return;
    e.preventDefault();
    fetch('/Proiect-Tehnologii-Web/api/auth/logout', { method: 'POST' })
        .finally(() => { window.location.href = '/Proiect-Tehnologii-Web/'; });
});
