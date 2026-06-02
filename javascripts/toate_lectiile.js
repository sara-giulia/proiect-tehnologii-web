function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

const PER_PAGE = 5;

const state = {
    categorieActiva:   '',
    dificultateActiva: '',
    paginaActuala:     1,
    toateLectiile:     [],
    lectiiCompletate:  []
};

function renderCard(lectie) {
    const completat   = state.lectiiCompletate.includes(lectie.slug);
    const imagineHtml = lectie.imagine_banner
        ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(lectie.imagine_banner)}" alt="${encodeHTML(lectie.titlu)}" loading="lazy">`
        : '';

    return `
        <a href="/Proiect-Tehnologii-Web/lectie/${encodeHTML(lectie.slug)}" class="tl-card${completat ? ' completat' : ''}">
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

function renderPaginare(total) {
    const totalPagini = Math.ceil(total / PER_PAGE);
    const container   = document.getElementById('tl-paginare');

    if (totalPagini <= 1) {
        container.innerHTML = '';
        return;
    }

    const pagina = state.paginaActuala;
    const set    = new Set([1, totalPagini]);
    for (let i = Math.max(1, pagina - 1); i <= Math.min(totalPagini, pagina + 1); i++) set.add(i);
    const pagini = [...set].sort((a, b) => a - b);

    let html = '<div class="tl-paginare">';
    html += `<button class="tl-pag-btn" data-pag="${pagina - 1}"${pagina === 1 ? ' disabled' : ''}>&#8249;</button>`;

    let prev = 0;
    for (const p of pagini) {
        if (p - prev > 1) html += '<span class="tl-pag-ellipsis">…</span>';
        html += `<button class="tl-pag-btn${p === pagina ? ' activ' : ''}" data-pag="${p}">${p}</button>`;
        prev = p;
    }

    html += `<button class="tl-pag-btn" data-pag="${pagina + 1}"${pagina === totalPagini ? ' disabled' : ''}>&#8250;</button>`;
    html += '</div>';

    container.innerHTML = html;

    container.querySelectorAll('.tl-pag-btn:not([disabled])').forEach(btn => {
        btn.addEventListener('click', () => {
            state.paginaActuala = parseInt(btn.dataset.pag);
            renderLectii();
            document.querySelector('.tl-continut').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

function renderLectii() {
    let lectii = state.toateLectiile;

    if (state.categorieActiva) {
        lectii = lectii.filter(l => l.slug_categorie === state.categorieActiva);
    }
    if (state.dificultateActiva) {
        lectii = lectii.filter(l => l.dificultate === state.dificultateActiva);
    }

    const total  = lectii.length;
    const start  = (state.paginaActuala - 1) * PER_PAGE;
    const pagina = lectii.slice(start, start + PER_PAGE);

    document.getElementById('tl-stats').textContent = total + ' lecții găsite';
    document.getElementById('tl-lista').innerHTML   = pagina.length
        ? pagina.map(renderCard).join('')
        : '<p style="color:#888;padding:16px 0">Nicio lecție nu corespunde filtrelor selectate.</p>';

    renderPaginare(total);
}

function buildDificultateFiltre() {
    const dinDate = [...new Set(state.toateLectiile.map(l => l.dificultate).filter(Boolean))];
    const ordine  = ['Începător', 'Intermediar', 'Avansat'];
    dinDate.sort((a, b) => {
        const ia = ordine.indexOf(a), ib = ordine.indexOf(b);
        if (ia === -1 && ib === -1) return a.localeCompare(b, 'ro');
        if (ia === -1) return 1;
        if (ib === -1) return -1;
        return ia - ib;
    });

    const container = document.getElementById('filtre-dificultate');
    container.innerHTML =
        '<button class="tl-filtru activ" data-val="">Toate</button>' +
        dinDate.map(d => `<button class="tl-filtru" data-val="${encodeHTML(d)}">${encodeHTML(d)}</button>`).join('');
}

function resetCategorie() {
    state.categorieActiva = '';
    document.querySelectorAll('#filtre-categorii .tl-filtru').forEach(b => {
        b.classList.toggle('activ', (b.dataset.categorie ?? '') === '');
    });
}

function resetDificultate() {
    state.dificultateActiva = '';
    document.querySelectorAll('#filtre-dificultate .tl-filtru').forEach(b => {
        b.classList.toggle('activ', b.dataset.val === '');
    });
}

function setupFiltre() {
    document.getElementById('filtre-categorii').addEventListener('click', e => {
        const btn = e.target.closest('.tl-filtru');
        if (!btn) return;
        state.categorieActiva = btn.dataset.categorie ?? '';
        state.paginaActuala   = 1;
        document.querySelectorAll('#filtre-categorii .tl-filtru').forEach(b => b.classList.remove('activ'));
        btn.classList.add('activ');
        renderLectii();
    });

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

async function init() {
    renderSkeleton();
    const userId = localStorage.getItem('gat_user_id');

    try {
        const [r] = await Promise.all([
            globalApiFetch('/Proiect-Tehnologii-Web/api/lectii'),
            new Promise(res => setTimeout(res, 800))
        ]);
        const json = await r.json();
        if (json.success) {
            state.toateLectiile = json.data.lectii ?? [];
        }
    } catch (e) {
        document.getElementById('tl-lista').innerHTML = '<p style="color:#888;padding:16px 0">Nu s-au putut încărca lecțiile.</p>';
        console.error(e);
        return;
    }

    if (userId) {
        try {
            const r    = await globalApiFetch('/Proiect-Tehnologii-Web/api/gradina');
            const json = await r.json();
            if (json.success) {
                state.lectiiCompletate = (json.data.plante ?? [])
                    .filter(p => p.castigat)
                    .map(p => p.slug);
            }
        } catch (e) {
            console.error(e);
        }
    }

    buildDificultateFiltre();
    renderLectii();
    setupFiltre();
}

init();
