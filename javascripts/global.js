/*
    Path global pentru toate fisierele Javascript, utilizat de toate celelalte scripturi pentru a
    nu depinde de o locatie hardcodata. 

    Pentru a realiza acest lucru, se extrage valoarea atributului "src" al tag-ului <script> 
    care include acest fisier, se elimina partea "/javascripts/global.js" si se pastreaza restul 
    ca fiind path-ul de baza global al aplicatiei.

*/

const globalScriptSrc = document.currentScript?.getAttribute('src') || '';
const globalBasePath = globalScriptSrc.endsWith('/javascripts/global.js')
    ? globalScriptSrc.slice(0, -'/javascripts/global.js'.length)
    : '';
window.APP_BASE_PATH = window.APP_BASE_PATH || globalBasePath;

// Wrapper peste fetch() folosit de aproape toate cererile API din aplicatie
// Pe langa fetch obisnuit, detecteaza raspunsuri ACCOUNT_BANNED si redirectioneaza utilizatorul
window.globalApiFetch = async function(url, options = {}) {
    const response = await fetch(url, options);

    let data = null;
    const contentType = response.headers.get('content-type') || '';

    // Daca raspunsul e JSON, il parseaza pentru a putea inspecta codul de eroare
    // Folosim .clone() pentru ca body-ul poate fi citit doar o data - lasam originalul intact
    if (contentType.includes('application/json')) {
        data = await response.clone().json();
    }

    // Detectie ban: server-ul trimite 403 + {code: 'ACCOUNT_BANNED', redirect: '/banned'}
    // (?. = optional chaining, evita crash daca data e null)
    if (response.status === 403 && data?.code === 'ACCOUNT_BANNED') {
        window.location.href = data.redirect || `${window.APP_BASE_PATH}/banned`;
        return null;
    }

    return response;  // returnam raspunsul original, neatins
};

// Interceptor global pentru click pe linkurile de logout (oriunde in pagina)
// Transforma navigarea normala intr-o cerere API POST + redirect la home
document.addEventListener('click', function(e) {
    // .closest urca pe parinti pana gaseste un <a> cu /logout in href (suporta click pe text/icon din interior)
    const link = e.target.closest('a[href*="/logout"]');
    if (!link) return;  // nu e link de logout - lasam click-ul sa se desfasoare normal

    e.preventDefault();  // opreste navigarea default (browser-ul ar fi mers la /logout)

    // Trimite cerere API si redirect la home indiferent de rezultat (.finally ruleaza mereu)
    fetch(`${window.APP_BASE_PATH}/api/auth/logout`, { method: 'POST' })
        .finally(() => { window.location.href = `${window.APP_BASE_PATH}/`; });
});

// Toggle pentru meniul mobil (hamburger). Pe desktop butonul e ascuns via CSS.
document.addEventListener('click', function(e) {
    const toggle = e.target.closest('.nav-toggle');
    if (toggle) {
        const nav = toggle.closest('nav');
        const open = nav.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        return;
    }

    // Click in afara meniului deschis -> il inchidem
    const openNav = document.querySelector('nav.nav-open');
    if (openNav && !e.target.closest('nav.nav-open')) {
        openNav.classList.remove('nav-open');
        const t = openNav.querySelector('.nav-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
    }
});
