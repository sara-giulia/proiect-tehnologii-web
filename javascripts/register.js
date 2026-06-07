// register.tpl NU include global.js (la fel ca login) => calculam basePath local din src-ul scriptului
const registerScriptSrc = document.currentScript?.getAttribute('src') || '';
const basePath = registerScriptSrc.endsWith('/javascripts/register.js')
    ? registerScriptSrc.slice(0, -'/javascripts/register.js'.length)
    : '';
const apiBase = `${basePath}/api`;

document.getElementById('form-register').addEventListener('submit', async function(e) {
    e.preventDefault(); // opreste submit-ul default (care ar reincarca pagina)

    const username           = document.getElementById('username').value.trim();
    const email              = document.getElementById('email').value.trim();
    const parola             = document.getElementById('parola').value;            // parolele NU se trim - spatiile pot fi intentionate
    const parola_confirmare  = document.getElementById('parola_confirmare').value;
    const eroareEl           = document.getElementById('eroare-register');

    eroareEl.textContent = ''; // curatam erorile vechi inainte de reincercare

    // Validari client-side; backend-ul revalideaza in /api/auth/register (unicitate username/email, format etc.)
    if (!username || !email || !parola || !parola_confirmare) {
        eroareEl.textContent = 'Completează toate câmpurile!';
        return;
    }

    if (parola !== parola_confirmare) {
        eroareEl.textContent = 'Parolele nu coincid!';
        return;
    }

    try {
        // parola_confirmare nu se trimite - backend-ul nu o foloseste, era doar verificare client-side
        const response = await fetch(apiBase + '/auth/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, email, parola })
        });

        const data = await response.json();

        if (data.success) {
            // backend-ul a creat user-ul SI a pus cookie-ul JWT => redirect direct la home (deja logat)
            window.location.href = `${basePath}/`;
        } else {
            eroareEl.textContent = data.eroare ?? 'Eroare la înregistrare.';
        }
    } catch (err) {
        // catch-ul prinde DOAR erori de retea/parse JSON (fetch nu arunca pe 4xx/5xx)
        eroareEl.textContent = 'Eroare de rețea. Încearcă din nou.';
    }
});
