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
    const container = document.getElementById('drafts-container');
    try {
        const drafts = await apiGet('/Proiect-Tehnologii-Web/api/drafts');
        renderDrafts(drafts);
    } catch (err) {
        container.innerHTML = '<p class="eroare" style="padding:20px">Nu s-au putut încărca drafturile.</p>';
        console.error(err);
    }
}

function renderDrafts(drafts) {
    const container = document.getElementById('drafts-container');
    if (!drafts.length) {
        container.innerHTML = '<p style="padding:20px">Nu există drafturi.</p>';
        return;
    }
    container.innerHTML = drafts.map(d => `
        <a href="/Proiect-Tehnologii-Web/create-lesson/${encodeHTML(String(d.id))}" class="card-lectie">
            <div class="card-lectie-info">
                <h2>${encodeHTML(d.titlu)}</h2>
                <p>${encodeHTML(d.descriere ?? '')}</p>
                <span class="badge-dificultate">${encodeHTML(d.dificultate)}</span>
                <span class="badge-categorie">${encodeHTML(d.categorie)}</span>
            </div>
            <span class="card-lectie-arrow">›</span>
        </a>
    `).join('');
}

init();
