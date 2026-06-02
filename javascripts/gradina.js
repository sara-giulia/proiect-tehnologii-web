function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function apiGet(url) {
    const r = await globalApiFetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
    return json.data;
}

async function init() {
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/gradina`);
        renderGradina(data);
    } catch (err) {
        document.getElementById('gradina-sectiuni').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca datele grădinii.</p>';
        console.error(err);
    }
}

function renderGradina(data) {
    const { plante, castigate, total } = data;

    document.getElementById('gradina-stats').innerHTML =
        `<span class="stat-numar">${castigate}/${total}</span><span class="stat-label">plante obținute</span>`;

    const procent = total > 0 ? Math.round((castigate / total) * 100) : 0;
    document.getElementById('gradina-progress-bar').style.width = procent + '%';

    const peCategorii = {};
    plante.forEach(p => {
        if (!peCategorii[p.categorie]) peCategorii[p.categorie] = [];
        peCategorii[p.categorie].push(p);
    });

    document.getElementById('gradina-sectiuni').innerHTML =
        Object.entries(peCategorii).map(([categorie, planteCat]) => `
            <div class="categorie-sectiune">
                <h2>${encodeHTML(categorie)}</h2>
                <div class="gradina-grid">
                    ${planteCat.map(p => `
                        <a href="${window.APP_BASE_PATH}/lectie/${encodeHTML(p.slug)}" class="planta ${p.castigat ? 'castigata' : 'blocata'}">
                            <div class="planta-imagine">
                                <img src="${window.APP_BASE_PATH}/${encodeHTML(p.premiu)}" alt="${encodeHTML(p.titlu)}"${p.castigat ? '' : ' style="filter: grayscale(100%)"'}>
                                ${p.castigat ? '' : '<div class="lacat">🔒</div>'}
                            </div>
                            <p class="planta-nume">${encodeHTML(p.titlu)}</p>
                        </a>
                    `).join('')}
                </div>
            </div>
        `).join('');
}

init();
