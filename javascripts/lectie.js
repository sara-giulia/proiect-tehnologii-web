function nl2br(str) {
    return encodeHTML(str).replace(/\n/g, '<br>');
}

/*
     Event listener pentru afisarea paginii. Daca pagina a fost restaurata din cache, se va reincarca pagina pentru a asigura ca 
     datele de pe pagina sunt la zi si cand acesta revine pe pagina. Totodata, previne utilizatorii care dau teste sa se intoarca
     direct pe pagina apasand butonul de back

*/

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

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
        if (data.id) initComentarii(data.id);
    } catch (err) {
        document.getElementById('lectie-header').innerHTML =
            '<p class="eroare" style="padding:20px">Nu s-au putut încărca datele lecției.</p>';
        console.error(err);
    }
}

let comentariiState = { id_lectie: null, is_admin: false, user_id: null };

async function initComentarii(id_lectie) {
    comentariiState.id_lectie = id_lectie;
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/comentarii/${id_lectie}`);
        comentariiState.is_admin = !!data.is_admin;
        comentariiState.user_id = data.user_id;
        renderComentarii(data.comentarii ?? []);
        if (data.user_id) {
            document.getElementById('comentariu-form').style.display = '';
            document.getElementById('comentariu-form').addEventListener('submit', trimiteComentariu);
        } else {
            document.getElementById('comentariu-login').style.display = '';
        }
        document.getElementById('comentarii-lista').addEventListener('click', stergeComentariuClick);
    } catch (err) {
        document.getElementById('comentarii-lista').innerHTML =
            '<p class="sidebar-text" style="color:#a32d2d">Eroare la încărcare</p>';
        console.error(err);
    }
}

function formatDataComentariu(isoStr) {
    if (!isoStr) return '';
    const d = new Date(isoStr.replace(' ', 'T'));
    if (isNaN(d.getTime())) return '';
    return d.toLocaleDateString('ro-RO', { day: '2-digit', month: '2-digit', year: 'numeric' }) +
           ' ' + d.toLocaleTimeString('ro-RO', { hour: '2-digit', minute: '2-digit' });
}

function comentariuHtml(c) {
    const stergeBtn = comentariiState.is_admin
        ? `<button type="button" class="comentariu-sterge" data-id="${c.id}" title="Șterge" aria-label="Șterge comentariul">🗑</button>`
        : '';
    return `<div class="comentariu" data-id="${c.id}">
                <div class="comentariu-head">
                    <span class="comentariu-autor">${encodeHTML(c.username)}</span>
                    ${stergeBtn}
                </div>
                <p class="comentariu-text">${nl2br(c.continut)}</p>
                <span class="comentariu-data">${encodeHTML(formatDataComentariu(c.data_publicare))}</span>
            </div>`;
}

function renderComentarii(comentarii) {
    const lista = document.getElementById('comentarii-lista');
    if (!comentarii.length) {
        lista.innerHTML = '<p class="sidebar-text" style="color:#aaa">Niciun comentariu încă</p>';
        return;
    }
    lista.innerHTML = comentarii.map(comentariuHtml).join('');
}

async function trimiteComentariu(e) {
    e.preventDefault();
    const input = document.getElementById('comentariu-input');
    const eroare = document.getElementById('comentariu-eroare');
    const continut = input.value.trim();
    eroare.style.display = 'none';
    if (!continut) return;

    try {
        const r = await globalApiFetch(`${window.APP_BASE_PATH}/api/comentarii/${comentariiState.id_lectie}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ continut })
        });
        const json = await r.json();
        if (!r.ok || !json.success) throw new Error(json.eroare ?? 'Eroare server');

        const lista = document.getElementById('comentarii-lista');
        const placeholder = lista.querySelector('p.sidebar-text');
        if (placeholder) lista.innerHTML = '';
        lista.insertAdjacentHTML('afterbegin', comentariuHtml(json.data));
        input.value = '';
    } catch (err) {
        eroare.textContent = err.message;
        eroare.style.display = '';
    }
}

async function stergeComentariuClick(e) {
    const btn = e.target.closest('.comentariu-sterge');
    if (!btn) return;
    if (!confirm('Sigur ștergi comentariul?')) return;
    const id = btn.dataset.id;
    try {
        const r = await globalApiFetch(`${window.APP_BASE_PATH}/api/comentarii/${id}`, { method: 'DELETE' });
        const json = await r.json();
        if (!r.ok || !json.success) throw new Error(json.eroare ?? 'Eroare server');
        const el = document.querySelector(`.comentariu[data-id="${id}"]`);
        if (el) el.remove();
        const lista = document.getElementById('comentarii-lista');
        if (!lista.querySelector('.comentariu')) {
            lista.innerHTML = '<p class="sidebar-text" style="color:#aaa">Niciun comentariu încă</p>';
        }
    } catch (err) {
        alert('Eroare: ' + err.message);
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
