const registerScriptSrc = document.currentScript?.getAttribute('src') || '';
const basePath = registerScriptSrc.endsWith('/javascripts/register.js')
    ? registerScriptSrc.slice(0, -'/javascripts/register.js'.length)
    : '';
const apiBase = `${basePath}/api`;

document.getElementById('form-register').addEventListener('submit', async function(e) {
    e.preventDefault();

    const username           = document.getElementById('username').value.trim();
    const email              = document.getElementById('email').value.trim();
    const parola             = document.getElementById('parola').value;
    const parola_confirmare  = document.getElementById('parola_confirmare').value;
    const eroareEl           = document.getElementById('eroare-register');

    eroareEl.textContent = '';

    if (!username || !email || !parola || !parola_confirmare) {
        eroareEl.textContent = 'Completează toate câmpurile!';
        return;
    }

    if (parola !== parola_confirmare) {
        eroareEl.textContent = 'Parolele nu coincid!';
        return;
    }

    try {
        const response = await fetch(apiBase + '/auth/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, email, parola })
        });

        const data = await response.json();

        if (data.success) {
            window.location.href = `${basePath}/`;
        } else {
            eroareEl.textContent = data.eroare ?? 'Eroare la înregistrare.';
        }
    } catch (err) {
        eroareEl.textContent = 'Eroare de rețea. Încearcă din nou.';
    }
});
