// login.tpl NU include global.js => calculam basePath local din src-ul scriptului curent
// (acelasi truc ca in global.js: scoatem "/javascripts/login.js" si ramane prefixul aplicatiei)
const loginScriptSrc = document.currentScript?.getAttribute('src') || '';
const basePath = loginScriptSrc.endsWith('/javascripts/login.js')
    ? loginScriptSrc.slice(0, -'/javascripts/login.js'.length)
    : '';
const apiBase = `${basePath}/api`;

document.getElementById('form-login').addEventListener('submit', async function(e) {
    e.preventDefault(); // opreste submit-ul default (care ar reincarca pagina)

    const username = document.getElementById('username').value.trim(); // .trim() scoate spatiile din capete (greseli de typing)
    const parola   = document.getElementById('parola').value;          // parola NU se trimuie - spatiile pot fi intentionale
    const eroareEl = document.getElementById('eroare-login');

    eroareEl.textContent = ''; // curatam erorile vechi inainte de a reincerca

    // Validare client-side de baza; backend-ul oricum revalideaza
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
            // backend-ul a pus deja cookie-ul JWT (HttpOnly) - browserul il trimite la urmatoarea cerere
            window.location.href = `${basePath}/`;
        } else {
            eroareEl.textContent = data.eroare ?? 'Eroare la autentificare.';
        }
    } catch (err) {
        // catch-ul prinde DOAR erori de retea/parse JSON (fetch nu arunca pe 4xx/5xx)
        eroareEl.textContent = 'Eroare de rețea. Încearcă din nou.';
    }
});
