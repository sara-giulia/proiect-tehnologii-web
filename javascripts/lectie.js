function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function nl2br(str) {
    return encodeHTML(str).replace(/\n/g, '<br>');
}

async function apiGet(url) {
    const r = await globalApiFetch(url);
    if (!r.ok) throw new Error(await r.text());
    const json = await r.json();
    if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
    return json.data;
}

async function init() {
    const slug = document.getElementById('lectie-page').dataset.slug;
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/lectie/${slug}`);
        renderLectie(data);
    } catch (err) {
        document.getElementById('lectie-header').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca datele lecției.</p>';
        console.error(err);
    }
}

function renderCamp(camp) {
    const id = `camp-${camp.id}`;
    switch (camp.tip) {
        case 1:
            return `<p id="${id}">${nl2br(camp.continut)}</p>`;
        case 2:
            return camp.imagine
                ? `<img id="${id}" src="${window.APP_BASE_PATH}/${encodeHTML(camp.imagine)}" class="imagine-mijloc" alt="Imagine lectie" loading="lazy" decoding="async">`
                : '';
        case 3:
            return `<div id="${id}" class="sfat-practic"><p class="sfat-titlu">Sfat practic</p><p>${nl2br(camp.sfat_practic)}</p></div>`;
        case 4: {
            const col = camp.continut;
            const stanga = col.tip_stanga === 'text'
                ? `<p>${nl2br(col.text_stanga ?? '')}</p>`
                : (col.img_stanga ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(col.img_stanga)}" class="imagine-lateral" alt="Imagine" loading="lazy" decoding="async">` : '');
            const dreapta = col.tip_dreapta === 'text'
                ? `<p>${nl2br(col.text_dreapta ?? '')}</p>`
                : (col.img_dreapta ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(col.img_dreapta)}" class="imagine-lateral" alt="Imagine" loading="lazy" decoding="async">` : '');
            return `<div id="${id}" class="sectiune-2col-preview"><div class="coloana-preview">${stanga}</div><div class="coloana-preview">${dreapta}</div></div>`;
        }
        default: return '';
    }
}

function renderLectie(data) {
    document.getElementById('lectie-header').innerHTML = `
        <div class="info-lectie">
            <a href="${window.APP_BASE_PATH}/">Lecții</a> ›
            <a href="${window.APP_BASE_PATH}/categorie/${encodeHTML(data.slug_categorie)}">${encodeHTML(data.categorie)}</a> ›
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
    const testMobileHtml = data.test_id
        ? (data.attempt_result_id
            ? `<a href="${window.APP_BASE_PATH}/test-result/${data.attempt_result_id}" class="buton-test buton-test-mobile">Vezi rezultatul testului</a>`
            : `<a href="${window.APP_BASE_PATH}/test/${data.test_id}" class="buton-test buton-test-mobile">Mergi la test</a>`)
        : '';

    document.getElementById('lectie-continut').innerHTML =
        `<div class="continut">${campuriHtml}</div>${momentHtml}${testMobileHtml}`;
}

init();
