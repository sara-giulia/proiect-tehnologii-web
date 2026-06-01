function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

const PER_PAGE = 5;

const state = {
    toateLectiile: [],
    paginaActuala: 1
};

async function apiGet(url) {
    const r = await globalApiFetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
    return json.data;
}

async function init() {
    const slug = document.getElementById('lista-lectii-page').dataset.slug;
    try {
        const data = await apiGet(`/Proiect-Tehnologii-Web/api/categorie/${slug}`);
        renderBanner(data);
        state.toateLectiile = data.lectii ?? [];
        renderLectii();
    } catch (err) {
        document.getElementById('lista-lectii-container').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca lecțiile.</p>';
        console.error(err);
    }
}

function renderBanner(data) {
    const imgHtml = data.imagine_banner
        ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(data.imagine_banner)}" alt="${encodeHTML(data.categorie)}">`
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

    if (!total) {
        container.innerHTML = '<p style="padding:20px">Nu există lecții în această categorie.</p>';
        document.getElementById('ll-paginare').innerHTML = '';
        return;
    }

    const start  = (state.paginaActuala - 1) * PER_PAGE;
    const pagina = state.toateLectiile.slice(start, start + PER_PAGE);

    container.innerHTML = pagina.map(l => `
        <a href="/Proiect-Tehnologii-Web/lectie/${encodeHTML(l.slug)}" class="card-lectie">
            <div class="card-lectie-imagine">
                ${l.poza_card
                    ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(l.poza_card)}" alt="${encodeHTML(l.titlu)}">`
                    : '<div class="imagine-placeholder-card"></div>'}
            </div>
            <div class="card-lectie-info">
                <h2>${encodeHTML(l.titlu)}</h2>
                <p>${encodeHTML(l.descriere ?? '')}</p>
                <span class="badge-dificultate">${encodeHTML(l.dificultate)}</span>
            </div>
            <span class="card-lectie-arrow">›</span>
        </a>
    `).join('');

    renderPaginare(total);
}

function renderPaginare(total) {
    const totalPagini = Math.ceil(total / PER_PAGE);
    const container   = document.getElementById('ll-paginare');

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
            document.getElementById('lista-lectii-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

init();
