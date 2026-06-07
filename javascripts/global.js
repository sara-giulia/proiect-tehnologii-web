/*
    Calculeaza dinamic path-ul de baza al aplicatiei, expune un wrapper peste fetch()
    si ataseaza listenere globale pentru logout si meniul mobil.
*/

// document.currentScript = tag-ul <script> care ruleaza acum; ?. evita crash daca lipseste
const globalScriptSrc = document.currentScript?.getAttribute('src') || '';
// taiem sufixul ca sa ramanem cu prefixul aplicatiei (ex: "/Proiect-Tehnologii-Web")
const globalBasePath = globalScriptSrc.endsWith('/javascripts/global.js')
    ? globalScriptSrc.slice(0, -'/javascripts/global.js'.length)
    : '';
// "||" = nu suprascriem daca scriptul e inclus de doua ori
window.APP_BASE_PATH = window.APP_BASE_PATH || globalBasePath;

// numarul de lectii afisate pe o pagina (lista_lectii.js si toate_lectiile.js)
window.LECTII_PER_PAGE = 5;

// Escape XSS pentru valori inserate cu innerHTML
function encodeHTML(str) {
    if (str == null) return '';
    const encodedCharacters = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(str).replace(/[&<>"']/g, c => encodedCharacters[c]);
}

// Wrapper peste fetch() folosit de aproape toate cererile API din aplicatie
window.globalApiFetch = async function(url, options = {}) {
    const response = await fetch(url, options);

    let data = null;
    const contentType = response.headers.get('content-type') || '';

    // body-ul se poate citi o singura data => .clone() ca sa lasam originalul intact pt. caller
    if (contentType.includes('application/json')) {
        data = await response.clone().json();
    }

    // ban detectat => redirect fortat; data?. evita crash daca nu e JSON
    if (response.status === 403 && data?.code === 'ACCOUNT_BANNED') {
        window.location.href = data.redirect || `${window.APP_BASE_PATH}/banned`;
        return null;
    }

    return response;
};

// Event delegation: un singur listener pe document prinde click-uri pe orice link de logout
document.addEventListener('click', function(e) {
    // .closest urca pe parinti => merge si daca user-ul da click pe iconita/text din interiorul <a>
    const link = e.target.closest('a[href*="/logout"]');
    if (!link) return;

    e.preventDefault();  // oprim navigarea default catre /logout

    // .finally ruleaza si pe succes si pe eroare => user-ul iese din cont oricum
    fetch(`${window.APP_BASE_PATH}/api/auth/logout`, { method: 'POST' })
        .finally(() => { window.location.href = `${window.APP_BASE_PATH}/`; });
});

// Toggle meniu mobil (hamburger). Pe desktop butonul e ascuns din CSS.
document.addEventListener('click', function(e) {
    const toggle = e.target.closest('.nav-toggle');
    if (toggle) {
        const nav = toggle.closest('nav');
        // .toggle() intoarce true daca clasa a fost adaugata, false daca scoasa
        const open = nav.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');  // accesibilitate (screen readers)
        return;
    }

    // click in afara meniului deschis => il inchidem
    const openNav = document.querySelector('nav.nav-open');
    if (openNav && !e.target.closest('nav.nav-open')) {
        openNav.classList.remove('nav-open');
        const t = openNav.querySelector('.nav-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
    }
});
