function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function apiGet(url) {
    const r = await fetch(url);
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
        renderLectii(data.lectii ?? []);
    } catch (err) {
        document.getElementById('lista-lectii-container').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca lecțiile.</p>';
        console.error(err);
    }
}

function renderBanner(data) {
    if (!data.imagine_banner) return;
    document.getElementById('banner-container').innerHTML = `
        <div class="banner-categorie">
            <img src="/Proiect-Tehnologii-Web/${encodeHTML(data.imagine_banner)}" alt="${encodeHTML(data.categorie)}">
            <div class="banner-text">
                <h1>${encodeHTML(data.categorie)}</h1>
                <p>${encodeHTML(data.descriere ?? '')}</p>
            </div>
        </div>
    `;
}

function renderLectii(lectii) {
    const container = document.getElementById('lista-lectii-container');
    if (!lectii.length) {
        container.innerHTML = '<p style="padding:20px">Nu există lecții în această categorie.</p>';
        return;
    }
    container.innerHTML = lectii.map(l => `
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
}

init();
