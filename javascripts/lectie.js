function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function nl2br(str) {
    return encodeHTML(str).replace(/\n/g, '<br>');
}

async function apiGet(url) {
    const r = await fetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
    return json.data;
}

async function init() {
    const slug = document.getElementById('lectie-page').dataset.slug;
    try {
        const data = await apiGet(`/Proiect-Tehnologii-Web/api/lectie/${slug}`);
        renderLectie(data);
    } catch (err) {
        document.getElementById('lectie-header').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca datele lecției.</p>';
        console.error(err);
    }
}

function renderCamp(camp) {
    switch (camp.tip) {
        case 1:
            return `<p>${nl2br(camp.continut)}</p>`;
        case 2:
            return camp.imagine
                ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(camp.imagine)}" class="imagine-mijloc" alt="Imagine lectie">`
                : '';
        case 3:
            return `<div class="sfat-practic"><p class="sfat-titlu">Sfat practic</p><p>${nl2br(camp.sfat_practic)}</p></div>`;
        case 4: {
            const col = camp.continut;
            const stanga = col.tip_stanga === 'text'
                ? `<p>${nl2br(col.text_stanga ?? '')}</p>`
                : (col.img_stanga ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(col.img_stanga)}" class="imagine-lateral" alt="Imagine">` : '');
            const dreapta = col.tip_dreapta === 'text'
                ? `<p>${nl2br(col.text_dreapta ?? '')}</p>`
                : (col.img_dreapta ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(col.img_dreapta)}" class="imagine-lateral" alt="Imagine">` : '');
            return `<div class="sectiune-2col-preview"><div class="coloana-preview">${stanga}</div><div class="coloana-preview">${dreapta}</div></div>`;
        }
        default: return '';
    }
}

function renderLectie(data) {
    document.getElementById('lectie-header').innerHTML = `
        <div class="info-lectie">
            <a href="/Proiect-Tehnologii-Web/">Lecții</a> ›
            <a href="/Proiect-Tehnologii-Web/categorie/${encodeHTML(data.slug_categorie)}">${encodeHTML(data.categorie)}</a> ›
            <span>${encodeHTML(data.titlu)}</span>
        </div>
        <div class="badges">
            <span class="badge-categorie">${encodeHTML(data.categorie)}</span>
            <span class="badge-dificultate">${encodeHTML(data.dificultate)}</span>
        </div>
        <h1>${encodeHTML(data.titlu)}</h1>
        <p class="descriere">${encodeHTML(data.descriere)}</p>
    `;

    const campuriHtml = (data.campuri ?? []).map(renderCamp).join('');
    const momentHtml = data.moment_propice
        ? `<div class="moment-propice"><p class="moment-titlu">Momentul propice</p><p>${encodeHTML(data.moment_propice)}</p></div>`
        : '';
    const testHtml = data.test_id
        ? (data.attempt_result_id
            ? `<a href="/Proiect-Tehnologii-Web/test-result/${data.attempt_result_id}" class="buton-test">Vezi rezultatul testului</a>`
            : `<a href="/Proiect-Tehnologii-Web/test/${data.test_id}" class="buton-test">Mergi la test</a>`)
        : '';

    document.getElementById('lectie-continut').innerHTML =
        `<div class="continut">${campuriHtml}</div>${momentHtml}${testHtml}`;
}

init();
