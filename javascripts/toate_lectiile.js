// Numarul de lectii pe pagina e definit in global.js (window.LECTII_PER_PAGE) ca sa fie aceeasi valoare in toate paginile care folosesc paginare
const PER_PAGE = window.LECTII_PER_PAGE;

// Tot statusul UI-ului trait in obiect unic — usor de citit/resetat, fara variabile globale impastiate
const state = {
    categorieActiva:   '', // slug categorie selectata in sidebar; '' = nicio categorie filtrata (Toate)
    dificultateActiva: '', // string dificultate selectata (ex: "Începător"); '' = toate
    paginaActuala:     1, // index pagina curenta (1-based, nu 0)
    toateLectiile:     [], // cache cu raspunsul de la /api/lectii — filtrarile se fac client-side peste el
    lectiiCompletate:  []  // slug-uri ale lectiilor pe care user-ul logat le-a finalizat (din /api/gradina)
};

// Construieste HTML-ul pentru o singura cartonas de lectie (folosit in lista din .tl-lista)
function renderCard(lectie) {
    // lookup O(n) intr-un array mic (~zeci de slug-uri) — Set ar fi peste-ingineering
    const completat   = state.lectiiCompletate.includes(lectie.slug);
    // banner-ul e optional in BD; daca lipseste, lasam div-ul .tl-card-imagine gol (CSS-ul ii da fundal placeholder)
    const imagineHtml = lectie.imagine_banner
        ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(lectie.imagine_banner)}" alt="${encodeHTML(lectie.titlu)}" loading="lazy">`
        : '';

    // intregul card e un <a> -> click oriunde duce la lectie; clasa 'completat' adauga indicator vizual (bifa/border verde din CSS)
    return `
        <a href="${window.APP_BASE_PATH}/lectie/${encodeHTML(lectie.slug)}" class="tl-card${completat ? ' completat' : ''}">
            <div class="tl-card-imagine">${imagineHtml}</div>
            <div class="tl-card-info">
                <div class="tl-card-badges">
                    <span class="badge-categorie">${encodeHTML(lectie.categorie)}</span>
                    <span class="badge-dificultate">${encodeHTML(lectie.dificultate)}</span>
                    ${completat ? '<span class="badge-completat">Completat</span>' : ''}
                </div>
                <h2>${encodeHTML(lectie.titlu)}</h2>
                <p>${encodeHTML(lectie.descriere ?? '')}</p>
            </div>
            <span class="tl-arrow">›</span>
        </a>`;
}

// Genereaza controalele de paginare (sageti + numere) sub lista de lectii
function renderPaginare(total) {
    const totalPagini = Math.ceil(total / PER_PAGE);
    const container   = document.getElementById('tl-paginare');

    // o singura pagina (sau zero) -> nu are sens sa afisam navigare
    if (totalPagini <= 1) {
        container.innerHTML = '';
        return;
    }

    const pagina = state.paginaActuala;

    // fereastra glisanta de max 3 numere centrata pe pagina curenta, ajustata la capete
    // exemplu: 10 pagini total, suntem pe 7 -> afisam 6, 7, 8; pe pagina 1 -> 1, 2, 3; pe pagina 10 -> 8, 9, 10
    let start = Math.max(1, pagina - 1);
    let end   = Math.min(totalPagini, start + 2);
    start     = Math.max(1, end - 2); // recalcul ca sa nu apara doar 1-2 numere cand suntem la final

    let html = '<div class="tl-paginare">';
    // sageata "anterior" — &#8249; e ‹ (single left-pointing angle); disabled pe prima pagina
    html += `<button class="tl-pag-btn" data-pag="${pagina - 1}"${pagina === 1 ? ' disabled' : ''}>&#8249;</button>`;

    // butoanele cu numere — pagina curenta primeste clasa .activ (highlight verde din CSS)
    for (let p = start; p <= end; p++) {
        html += `<button class="tl-pag-btn${p === pagina ? ' activ' : ''}" data-pag="${p}">${p}</button>`;
    }

    // sageata "urmator" — &#8250; e › (single right-pointing angle); disabled pe ultima pagina
    html += `<button class="tl-pag-btn" data-pag="${pagina + 1}"${pagina === totalPagini ? ' disabled' : ''}>&#8250;</button>`;
    html += '</div>';

    container.innerHTML = html;

    // attach handler doar pe butoanele active (sariam peste cele cu :disabled)
    container.querySelectorAll('.tl-pag-btn:not([disabled])').forEach(btn => {
        btn.addEventListener('click', () => {
            state.paginaActuala = parseInt(btn.dataset.pag);
            renderLectii(); // redesenam lista cu noua felie + regeneram paginarea (active button se muta)
            // scroll inapoi la inceputul listei ca user-ul sa nu ramana ancorat in josul paginii vechi
            document.querySelector('.tl-continut').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

// Refiltreaza state.toateLectiile in functie de filtrele active si afiseaza felia paginii curente
function renderLectii() {
    let lectii = state.toateLectiile;

    // filtrele se aplica in cascada: intai pe categorie, apoi pe dificultate (poti avea ambele active simultan)
    if (state.categorieActiva) {
        lectii = lectii.filter(l => l.slug_categorie === state.categorieActiva);
    }
    if (state.dificultateActiva) {
        lectii = lectii.filter(l => l.dificultate === state.dificultateActiva);
    }

    const total  = lectii.length;
    // felie paginare: pagina 1 -> [0, PER_PAGE), pagina 2 -> [PER_PAGE, 2*PER_PAGE) ...
    const start  = (state.paginaActuala - 1) * PER_PAGE;
    const pagina = lectii.slice(start, start + PER_PAGE);

    document.getElementById('tl-stats').textContent = total + ' lecții găsite';
    // daca dupa filtrare ramane 0 -> mesaj user-friendly in loc de zona goala
    document.getElementById('tl-lista').innerHTML   = pagina.length
        ? pagina.map(renderCard).join('')
        : '<p style="color:#888;padding:16px 0">Nicio lecție nu corespunde filtrelor selectate.</p>';

    renderPaginare(total);
}

// Construieste butoanele de filtru pentru dificultate, derivate DINAMIC din lectiile incarcate
// (nu hardcodam lista — daca admin adauga o noua dificultate in BD, apare automat aici)
function buildDificultateFiltre() {
    // Set elimina duplicatele, filter(Boolean) scoate null/undefined daca o lectie n-are dificultate setata
    const dinDate = [...new Set(state.toateLectiile.map(l => l.dificultate).filter(Boolean))];
    // ordinea logica preferata; orice valoare neasteptata din BD (typo, dificultate noua) cade dupa
    const ordine  = ['Începător', 'Intermediar', 'Avansat'];
    // sort custom: dificultatile cunoscute in ordinea logica de mai sus, restul (necunoscute) alfabetic la coada
    dinDate.sort((a, b) => {
        const ia = ordine.indexOf(a), ib = ordine.indexOf(b);
        if (ia === -1 && ib === -1) return a.localeCompare(b, 'ro'); // ambele necunoscute -> alfabetic romanesc
        if (ia === -1) return 1;  // a necunoscut -> dupa b
        if (ib === -1) return -1; // b necunoscut -> dupa a
        return ia - ib;           // ambele cunoscute -> ordinea din array-ul 'ordine'
    });

    const container = document.getElementById('filtre-dificultate');
    // butonul "Toate" e default activ (data-val gol = nicio filtrare)
    container.innerHTML =
        '<button class="tl-filtru activ" data-val="">Toate</button>' +
        dinDate.map(d => `<button class="tl-filtru" data-val="${encodeHTML(d)}">${encodeHTML(d)}</button>`).join('');
}

// Inregistreaza handler-e de click pentru cele doua bare de filtre (categorii + dificultate)
// Folosim event delegation pe container — un singur listener per bara, indiferent cate butoane apar
function setupFiltre() {
    document.getElementById('filtre-categorii').addEventListener('click', e => {
        const btn = e.target.closest('.tl-filtru');
        if (!btn) return; // click in afara unui buton (ex: padding-ul barei) -> ignoram
        state.categorieActiva = btn.dataset.categorie ?? ''; // butonul "Toate" are data-categorie="" -> dezactiveaza filtrul
        state.paginaActuala   = 1; // reset pagina ca user-ul sa nu apara pe pagina 5 in rezultate care au doar 2
        // mutam clasa .activ de pe vechiul buton pe noul buton selectat
        document.querySelectorAll('#filtre-categorii .tl-filtru').forEach(b => b.classList.remove('activ'));
        btn.classList.add('activ');
        renderLectii();
    });

    // acelasi pattern ca mai sus, doar ca pe alta bara si alt atribut data-*
    document.getElementById('filtre-dificultate').addEventListener('click', e => {
        const btn = e.target.closest('.tl-filtru');
        if (!btn) return;
        state.dificultateActiva = btn.dataset.val ?? '';
        state.paginaActuala     = 1;
        document.querySelectorAll('#filtre-dificultate .tl-filtru').forEach(b => b.classList.remove('activ'));
        btn.classList.add('activ');
        renderLectii();
    });
}

// Loading state vizual: N carduri "fantoma" cu blocuri gri animate (CSS .sk are animatie shimmer)
// Apelat o singura data la inceputul lui init() inainte de fetch, ca pagina sa nu para inghetata
function renderSkeleton(n = 6) {
    document.getElementById('tl-lista').innerHTML = Array.from({length: n}, () => `
        <div class="tl-card tl-card-skeleton">
            <div class="sk sk-imagine"></div>
            <div class="tl-card-info">
                <div class="tl-card-badges">
                    <span class="sk sk-badge" style="width:58px"></span>
                    <span class="sk sk-badge" style="width:68px"></span>
                </div>
                <div class="sk sk-titlu"></div>
                <div class="sk sk-desc"></div>
            </div>
        </div>`).join('');
}

// Entry point — ruleaza la incarcarea paginii (chemat la final cu init())
async function init() {
    renderSkeleton(); // arata placeholder-uri imediat ca pagina sa nu fie alba pana vine raspunsul
    // flag setat la login / sters la logout — il folosim doar ca sa decidem daca mai cerem /api/gradina
    const userId = localStorage.getItem('gat_user_id');

    // Etapa 1: lectiile (pentru toata lumea, logat sau nu)
    try {
        // Promise.all cu setTimeout(800) tine skeleton-ul vizibil minim 800ms chiar daca raspunsul vine instant
        // (evita "flicker"-ul cand reteaua e rapida — skeleton aparut 50ms si imediat dispare arata urat)
        const [r] = await Promise.all([
            globalApiFetch(`${window.APP_BASE_PATH}/api/lectii`),
            new Promise(res => setTimeout(res, 800))
        ]);
        const json = await r.json();
        if (json.success) {
            state.toateLectiile = json.data.lectii ?? []; // ?? [] = fallback defensiv daca API-ul intoarce data fara cheia 'lectii'
        }
    } catch (e) {
        // eroare retea / server 500 -> inlocuim skeleton-ul cu mesaj + log in consola pentru debug
        document.getElementById('tl-lista').innerHTML = '<p style="color:#888;padding:16px 0">Nu s-au putut încărca lecțiile.</p>';
        console.error(e);
        return; // iesim — fara lectii nu are sens sa randam filtre sau paginare
    }

    // Etapa 2: lectiile completate (doar pentru utilizatorii logati — /api/gradina cere autentificare)
    if (userId) {
        try {
            const r    = await globalApiFetch(`${window.APP_BASE_PATH}/api/gradina`);
            const json = await r.json();
            if (json.success) {
                // o planta e "castigat" doar daca testul lectiei e promovat -> echivaleaza cu lectie finalizata
                // extragem doar slug-urile ca renderCard sa poata face un includes() rapid pentru badge "Completat"
                state.lectiiCompletate = (json.data.plante ?? [])
                    .filter(p => p.castigat)
                    .map(p => p.slug);
            }
        } catch (e) {
            // esecul aici nu e fatal — pagina merge si fara markerele "completat", deci nu afisam eroare user-ului
            console.error(e);
        }
    }

    // Bootstrap final: construim filtrele dinamice, randam prima pagina si atasam listeners-ii
    buildDificultateFiltre();
    renderLectii();
    setupFiltre();
}

init();
