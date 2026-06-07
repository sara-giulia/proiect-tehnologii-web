const PER_PAGE = window.LECTII_PER_PAGE; // sursa unica in global.js

// state global: toate lectiile dintr-o categorie + pagina curenta
// (paginare client-side — tinem totul in memorie si decupam local; OK pt. categorii mici,
//  daca lectiile cresc semnificativ mutam paginarea pe server cu LIMIT/OFFSET)
const state = {
    toateLectiile: [],
    paginaActuala: 1
};

// wrapper peste globalApiFetch: extrage .data si arunca pe success:false sau HTTP error
async function apiGet(url) {
    const r = await globalApiFetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
    return json.data;
}

// punct de start: ia slug-ul din template, fetch + render
async function init() {
    const slug = document.getElementById('lista-lectii-page').dataset.slug; // slug setat de PHP in data-slug pe <main>
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/categorie/${slug}`);
        renderBanner(data);
        state.toateLectiile = data.lectii ?? []; // ?? [] = daca lipsesc lectii, ramanem cu lista goala (nu undefined)
        renderLectii();
    } catch (err) {
        // eroare reala (fetch picat, JSON invalid, success:false) → mesaj in UI + log
        document.getElementById('lista-lectii-container').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca lecțiile.</p>';
        console.error(err);
    }
}

function renderBanner(data) {
    // imaginea de banner e optionala — daca lipseste, randam doar titlul + descrierea
    const imgHtml = data.imagine_banner
        ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(data.imagine_banner)}" alt="${encodeHTML(data.categorie)}">`
        : '';
    document.getElementById('banner-container').innerHTML = `
        <div class="banner-categorie">
            ${imgHtml}
            <div class="banner-text">
                <h1>${encodeHTML(data.categorie)}</h1>
                <p>${encodeHTML(data.descriere ?? '')}</p>
            </div>
        </div>
    `;
}

function renderLectii() {
    const container = document.getElementById('lista-lectii-container');
    const total     = state.toateLectiile.length;

    // categorie goala: mesaj + curatam containerul de paginare (poate avea continut vechi)
    if (!total) {
        container.innerHTML = '<p style="padding:20px">Nu există lecții în această categorie.</p>';
        document.getElementById('ll-paginare').innerHTML = '';
        return;
    }

    // decupam pagina curenta din array-ul total
    const start  = (state.paginaActuala - 1) * PER_PAGE;
    const pagina = state.toateLectiile.slice(start, start + PER_PAGE);

    // un <a> per lectie; daca nu avem poza_card, punem un placeholder (vezi CSS .imagine-placeholder-card)
    container.innerHTML = pagina.map(l => `
        <a href="${window.APP_BASE_PATH}/lectie/${encodeHTML(l.slug)}" class="card-lectie">
            <div class="card-lectie-imagine">
                ${l.poza_card
                    ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(l.poza_card)}" alt="${encodeHTML(l.titlu)}" loading="lazy">`
                    : '<div class="imagine-placeholder-card"></div>'}
            </div>
            <div class="card-lectie-info">
                <h2>${encodeHTML(l.titlu)}</h2>
                <p>${encodeHTML(l.descriere ?? '')}</p>
                <span class="badge-dificultate">${l.dificultate}</span>
            </div>
            <span class="card-lectie-arrow">›</span>
        </a>
    `).join('');

    renderPaginare(total);
}

function renderPaginare(total) {
    const totalPagini = Math.ceil(total / PER_PAGE);
    const container   = document.getElementById('ll-paginare');

    // o singura pagina → nu randam nimic
    if (totalPagini <= 1) {
        container.innerHTML = '';
        return;
    }

    const pagina = state.paginaActuala;

    // fereastra glisanta de max 3 numere centrata pe pagina curenta, ajustata la capete
    let start = Math.max(1, pagina - 1);
    let end   = Math.min(totalPagini, start + 2);
    start     = Math.max(1, end - 2); // re-ajustare cand suntem aproape de ultima pagina

    let html = '<div class="tl-paginare">';
    // sageata « (prev) — dezactivata pe pagina 1
    html += `<button class="tl-pag-btn" data-pag="${pagina - 1}"${pagina === 1 ? ' disabled' : ''}>&#8249;</button>`;

    for (let p = start; p <= end; p++) {
        html += `<button class="tl-pag-btn${p === pagina ? ' activ' : ''}" data-pag="${p}">${p}</button>`;
    }

    // sageata » (next) — dezactivata pe ultima pagina
    html += `<button class="tl-pag-btn" data-pag="${pagina + 1}"${pagina === totalPagini ? ' disabled' : ''}>&#8250;</button>`;
    html += '</div>';

    container.innerHTML = html;

    // legam click pe fiecare buton activ → schimba pagina + scroll smooth la inceputul listei
    container.querySelectorAll('.tl-pag-btn:not([disabled])').forEach(btn => {
        btn.addEventListener('click', () => {
            state.paginaActuala = parseInt(btn.dataset.pag);
            renderLectii();
            document.getElementById('lista-lectii-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

// pornim imediat — scriptul e la finalul <body>, deci DOM-ul exista deja
init();
