const loginScriptSrc = document.currentScript?.getAttribute('src') || '';
const basePath = loginScriptSrc.endsWith('/javascripts/login.js')
    ? loginScriptSrc.slice(0, -'/javascripts/login.js'.length)
    : '';
const apiBase = `${basePath}/api`;

document.getElementById('form-login').addEventListener('submit', async function(e) {
    e.preventDefault();

    const username = document.getElementById('username').value.trim();
    const parola   = document.getElementById('parola').value;
    const eroareEl = document.getElementById('eroare-login');

    eroareEl.textContent = '';

    if (!username || !parola) {
        eroareEl.textContent = 'Completează toate câmpurile!';
        return;
    }

    try {
        const response = await fetch(apiBase + '/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, parola })
        });

        const data = await response.json();

        if (data.success) {
            window.location.href = `${basePath}/`;
        } else {
            eroareEl.textContent = data.eroare ?? 'Eroare la autentificare.';
        }
    } catch (err) {
        eroareEl.textContent = 'Eroare de rețea. Încearcă din nou.';
    }
});
