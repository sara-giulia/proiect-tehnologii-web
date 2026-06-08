// Pagina /gradina — afiseaza vizual lista de plante (lectii cu premiu) pentru user-ul logat
// Plantele castigate apar color + clickabile, cele blocate apar grayscale cu lacat
// Datele vin din /api/gradina (autentificat) — server-ul a sortat deja pe categorie + id_lectie

// Wrapper peste fetch pentru GET — parseaza JSON si arunca eroare daca raspunsul nu e OK
// Diferenta fata de apiGet din profil.js: aici la non-ok citim raspunsul ca text (nu JSON), util cand server-ul intoarce HTML de eroare
async function apiGet(url) {
    const r = await globalApiFetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută'); // ?? fallback daca server-ul a omis cheia 'eroare'
    return json.data;
}

// Entry point — ruleaza la incarcarea paginii (chemat la final cu init())
async function init() {
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/gradina`);
        renderGradina(data);
    } catch (err) {
        // Esec retea / 401 / 500 — inlocuim zona de continut cu mesaj de eroare
        // Stilul .eroare vine din global.css; padding inline ca mesajul sa nu fie lipit de margine
        document.getElementById('gradina-sectiuni').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca datele grădinii.</p>';
        console.error(err);
    }
}

// Compune tot HTML-ul gradinii din datele primite
function renderGradina(data) {
    // Destructurare ca sa avem nume scurte: { plante: [...], castigate: 5, total: 19 }
    const { plante, castigate, total } = data;

    // Sectiunea de statistici din header: "5/19 plante obtinute"
    document.getElementById('gradina-stats').innerHTML =
        `<span class="stat-numar">${castigate}/${total}</span><span class="stat-label">plante obținute</span>`;

    // Bara de progres — ternar previne impartirea la 0 daca nu sunt deloc plante in BD
    const procent = total > 0 ? Math.round((castigate / total) * 100) : 0;
    document.getElementById('gradina-progress-bar').style.width = procent + '%';

    // Grupare client-side dupa categorie: { 'Sortat alfabetic': [planta1, planta2], 'Irigare': [...], ... }
    // Desi server-ul sorteaza deja pe categorie, gruparea efectiva intr-un dictionar o face JS
    // (alternativa: detect category breaks intr-un singur loop, dar e mai putin clar)
    const peCategorii = {};
    plante.forEach(p => {
        if (!peCategorii[p.categorie]) peCategorii[p.categorie] = [];
        peCategorii[p.categorie].push(p);
    });

    // Construim HTML-ul pentru fiecare categorie + plantele ei
    // Object.entries -> array de [cheie, valoare]; map -> string HTML; join -> concatenam
    document.getElementById('gradina-sectiuni').innerHTML =
        Object.entries(peCategorii).map(([categorie, planteCat]) => `
            <div class="categorie-sectiune">
                <h2>${encodeHTML(categorie)}</h2>
                <div class="gradina-grid">
                    ${planteCat.map(p => `
                        <a href="${window.APP_BASE_PATH}/lectie/${encodeHTML(p.slug)}" class="planta ${p.castigat ? 'castigata' : 'blocata'}">
                            <div class="planta-imagine">
                                <img src="${window.APP_BASE_PATH}/${encodeHTML(p.premiu)}" alt="${encodeHTML(p.titlu)}">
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
