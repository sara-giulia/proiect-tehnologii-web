// Prefix pentru toate cererile API — toate endpoint-urile incep cu /api/...
const apiPath = window.APP_BASE_PATH + '/api';

// ── Helpers ───────────────────────────────────────────────────────────────────

// Converteste un string ISO (ex: "2026-06-08T14:23:00") in format romanesc dd/mm/yyyy
// Folosit la sectiunea "Activitate recenta" pentru data ultimei actualizari a unei lectii
function formatData(isoStr) {
    if (!isoStr) return ''; // defensive: daca BD a intors null/undefined, nu crapa
    const d = new Date(isoStr);
    return d.toLocaleDateString('ro-RO', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

// Wrapper peste fetch pentru GET — adauga base path, parseaza JSON si arunca eroare unificata daca status != ok
// globalApiFetch e din global.js si trateaza automat redirect-uri pentru ACCOUNT_BANNED
async function apiGet(cale) {
    const result = await globalApiFetch(apiPath + cale);
    const response = await result.json().catch(() => null); // catch(() => null) = daca raspunsul nu e JSON valid, lasam null in loc sa cada parserul
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response; // API-ul nostru intoarce {success, data}; daca lipseste 'data' ne intoarcem la raspunsul brut
}

// ── Init ──────────────────────────────────────────────────────────────────────

// Punct de intrare — ruleaza la incarcarea paginii (chemat la final cu init())
// Aduce datele profilului prin /api/profil si umple sectiunile dinamice
async function init() {
    try {
        const data = await apiGet('/profil');
        if (!data || typeof data !== 'object') throw new Error('Răspuns invalid: ' + JSON.stringify(data));
        renderProfil(data);
    } catch (err) {
        // Eroare retea / 401 (user sters) / 500 — afisam mesaj in zona de statistici
        console.error(err);
        const container = document.getElementById('statistici-container');
        if (container){
            // construim cu createElement (nu innerHTML) ca err.message sa nu fie interpretat ca HTML (anti-XSS)
            const paragraph = document.createElement('p');
            paragraph.textContent = err.message;
            paragraph.style.color = '#c0392b';
            container.innerHTML = '';
            container.appendChild(paragraph);
        }
    }
}

// Distribuie datele primite catre sub-randerele de sectiuni
// Admin-ul primeste doar info de baza — restul sectiunilor (statistici, activitate, progres) sunt doar pentru useri normali
function renderProfil(data) {
    document.getElementById('display-username').textContent = data.username ?? '';
    document.getElementById('display-email').textContent = data.email ?? '';
    document.getElementById('display-luna').textContent = data.luna ?? ''; // "Membru din MM/YYYY"

    if (data.rol !== 'admin') {
        renderStatistici(data);
        renderActivitate(data.activitate_recenta ?? []); // ?? [] = fallback defensiv daca API uita campul
        renderProgres(data.progres_categorii ?? []);
    }
}

// Cele 4 carduri de statistici (puncte, lectii, plante, pozitie) din partea de sus
function renderStatistici(data) {
    const container = document.getElementById('statistici-container');
    if (!container) return;
    const items = [
        { numar: data.puncte,                   label: 'puncte totale' },
        { numar: data.lectii_completate,        label: 'lecții completate' },
        { numar: data.plante_castigate,         label: 'plante câștigate' },
        { numar: '#' + data.pozitie_clasament,  label: 'poziție clasament' } // prefix '#' pentru claritate vizuala (#1, #42 etc.)
    ];
    // map() construieste array-ul de carduri, join('') le concateneaza intr-un singur HTML
    container.innerHTML = '<div class="statistici-grid">' +
        items.map(i => `<div class="stat-card"><div class="stat-numar">${encodeHTML(i.numar)}</div><div class="stat-label">${encodeHTML(i.label)}</div></div>`).join('') +
        '</div>';
}

// Lista cu ultimele 3 lectii finalizate (titlul + data, click duce pe pagina lectiei)
function renderActivitate(activitate) {
    const container = document.getElementById('activitate-container');
    if (!container || activitate.length === 0) return; // nu randam sectiunea daca user-ul n-a finalizat nicio lectie
    container.innerHTML = '<div class="profil-sectiune"><h2 class="sectiune-titlu">Activitate recentă</h2>' +
        activitate.map(act =>
            `<div class="activitate-rand"><a href="${window.APP_BASE_PATH}/lectie/${encodeHTML(act.slug)}" class="activitate-lectie">${encodeHTML(act.titlu)}</a><span class="activitate-data">${formatData(act.data_ultima_actualizare)}</span></div>`
        ).join('') +
        '</div>';
}

// Bara de progres per categorie ("X/Y completate" cu un progress bar vizual)
function renderProgres(progres) {
    const container = document.getElementById('progres-container');
    if (!container || progres.length === 0) return;
    container.innerHTML = '<div class="profil-sectiune"><h2 class="sectiune-titlu">Progres pe categorii</h2>' +
        progres.map(cat => {
            // ternar previne impartirea la 0 daca o categorie n-are nicio lectie publicata
            const procent = cat.total_lectii > 0 ? Math.round((cat.lectii_completate / cat.total_lectii) * 100) : 0;
            return `<div class="categorie-progres"><div class="categorie-info"><span class="categorie-nume">${encodeHTML(cat.nume)}</span><span class="categorie-cifre">${encodeHTML(cat.lectii_completate)}/${encodeHTML(cat.total_lectii)}</span></div><div class="progress-bar-container"><div class="progress-bar" style="width:${procent}%"></div></div></div>`;
        }).join('') +
        '</div>';
}

// ── UI ────────────────────────────────────────────────────────────────────────

// Comuta intre modul "vizualizare profil" si "editare profil" (toggle pe clasa .ascuns)
function arataFormular() {
    document.getElementById('profil-date').classList.add('ascuns');
    document.getElementById('profil-form').classList.remove('ascuns');
}

function ascundeFormular() {
    document.getElementById('profil-date').classList.remove('ascuns');
    document.getElementById('profil-form').classList.add('ascuns');
    // Curatam mesajul de succes/eroare ca sa nu ramana afisat data viitoare cand deschidem formul
    const mesaj = document.getElementById('mesaj-profil');
    mesaj.textContent = '';
    mesaj.className = '';
}

// Wrapper peste fetch pentru PUT — identic cu apiGet dar adauga method+body
// (duplicare cosmetica fata de apiGet; ar putea fi un singur apiCall, dar separarea ramane clara pentru cititor)
async function apiPut(cale, body) {
    const result = await globalApiFetch(apiPath + cale, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
    });
    const response = await result.json().catch(() => null);
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response;
}

// Afiseaza mesaj de feedback in formul de editare (clasa 'succes' = verde, 'eroare' = rosu, din global.css)
function afiseazaMesaj(text, tip) {
    const div = document.getElementById('mesaj-profil');
    div.textContent = text;
    div.className = tip;
}

// Atasare listener-i pentru toggle-ul intre vizualizare si editare
// Nu folosim event delegation aici — sunt doar doua butoane fixe in DOM
document.getElementById('btn-modifica-profil').addEventListener('click', arataFormular);
document.getElementById('btn-anuleaza-profil').addEventListener('click', ascundeFormular);

init();

// Event delegation pe document pentru cele 3 formulare din partea de editare
// Avantaj: un singur listener prinde toate submit-urile; usor de extins cu un nou form fara cod nou
document.addEventListener('submit', async function(e) {
    const form = e.target;

    // FORM 1: actualizare username + email
    if (form.id === 'form-info') {
        e.preventDefault(); // oprim submit-ul nativ (am face full page reload)
        const username = form.username.value;
        const email = form.email.value;
        try {
            await apiPut('/profil', { username, email });
            // Sincronizam DOM-ul cu noile valori (display nume + email + bara de nav)
            // Altfel ar trebui sa re-fetch-uim /api/profil sau sa refresh-uim pagina
            document.getElementById('display-username').textContent = username;
            document.getElementById('display-email').textContent = email;
            document.getElementById('display-profil-nume').textContent = username;
            document.getElementById('nav-username').textContent = 'Contul meu: ' + username;
            afiseazaMesaj('Informațiile au fost actualizate!', 'succes');
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }

    // FORM 2: schimbare parola
    } else if (form.id === 'form-parola') {
        e.preventDefault();
        const parola_noua = form.parola_noua.value;
        const parola_confirmare = form.parola_confirmare.value;
        // Validare client-side: cele doua parole noi trebuie sa coincida (UX rapid, fara round-trip la server)
        if (parola_noua !== parola_confirmare) {
            afiseazaMesaj('Parolele nu coincid!', 'eroare');
            return;
        }
        try {
            await apiPut('/profil/parola', {
                parola_veche: form.parola_veche.value,
                parola_noua
            });
            afiseazaMesaj('Parola a fost actualizată!', 'succes');
            form.reset(); // golim toate cele 3 inputuri (parola veche + noua + confirmare)
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }

    // FORM 3: upload poza profil
    } else if (form.id === 'form-poza') {
        e.preventDefault();
        // FormData (nu JSON) — fisierele binare se trimit ca multipart/form-data
        // NU setam Content-Type manual: browser-ul il pune cu boundary corect
        const formData = new FormData(form);
        try {
            const result = await globalApiFetch(apiPath + '/profil/photo', {
                method: 'POST', // POST (nu PUT) pentru ca creeaza un fisier nou pe server (semantica REST)
                body: formData
            });
            const response = await result.json().catch(() => null);
            if (!result.ok) throw new Error(response?.eroare || 'Eroare server');
            const poza = response?.data?.poza;
            if (poza) {
                // Inlocuim placeholder-ul (div cu initiala) sau imaginea veche cu un img nou
                // replaceWith() inlocuieste nodul in DOM cu altul (ne pastreaza id-ul 'img-profil' pe urmatorul upload)
                const vechi = document.getElementById('img-profil');
                const img = document.createElement('img');
                img.src = `${window.APP_BASE_PATH}/` + poza;
                img.alt = 'Poza profil';
                img.className = 'poza-profil';
                img.id = 'img-profil';
                vechi.replaceWith(img);
            }
            afiseazaMesaj('Poza a fost actualizată!', 'succes');
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }
    }
});
