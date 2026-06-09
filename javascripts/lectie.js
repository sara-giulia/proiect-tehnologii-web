// HTML pentru starea "lista goala", folosit si la randare initiala si dupa ce sterge ultimul comentariu
const COMENTARII_GOL_HTML = '<p class="sidebar-text" data-placeholder="empty" style="color:#aaa">Niciun comentariu încă</p>';

// Escape HTML + newline -> <br> (ordinea conteaza: escape mai INTAI, apoi adaugam <br> brut)
function nl2br(str) {
    return encodeHTML(str).replace(/\n/g, '<br>');
}

// Pageshow ruleaza atat la prima incarcare (persisted=false) cat si la restore din bfcache (persisted=true).
// Persisted -> reload pt date proaspete + ca utilizatorul aflat in test sa nu revina pe lectie cu back.
// Non-persisted -> apelam init() de AICI (nu mai inline jos), ca sa nu pornim un fetch inutil exact inainte de reload.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
        return;
    }
    init();
});

// GET wrapper cu timeout (AbortController) + unwrap {success, data, eroare}
async function apiGet(url, timeoutMs = 15000) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), timeoutMs);
    try {
        const r = await globalApiFetch(url, { signal: controller.signal });
        if (!r.ok) throw new Error(await r.text());
        const json = await r.json();
        if (!json.success) throw new Error(json.eroare ?? 'Eroare necunoscută');
        return json.data;
    } finally {
        clearTimeout(timer);
    }
}

// Entry point: ia slug-ul din data-slug (injectat de template), cere datele lectiei si randeaza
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

// State global pentru sectiunea de comentarii (folosit ca sa avem id_lectie disponibil in handler-e)
let comentariiState = { id_lectie: null, is_admin: false, user_id: null };

async function initComentarii(id_lectie) {
    comentariiState.id_lectie = id_lectie;
    try {
        const data = await apiGet(`${window.APP_BASE_PATH}/api/comentarii/${id_lectie}`);
        comentariiState.is_admin = !!data.is_admin;
        comentariiState.user_id = data.user_id;
        renderComentarii(data.comentarii ?? []);
        // Form vizibil doar pentru utilizatorii logati; guest-ii vad CTA-ul de login
        if (data.user_id) {
            document.getElementById('comentariu-form').style.display = '';
            document.getElementById('comentariu-form').addEventListener('submit', trimiteComentariu);
        } else {
            document.getElementById('comentariu-login').style.display = '';
        }
        // Event delegation pentru butoanele de stergere (apare/dispare dinamic dupa render)
        document.getElementById('comentarii-lista').addEventListener('click', stergeComentariuClick);
    } catch (err) {
        document.getElementById('comentarii-lista').innerHTML =
            '<p class="sidebar-text" style="color:#a32d2d">Eroare la încărcare</p>';
        console.error(err);
    }
}

// MySQL TIMESTAMP vine ca "YYYY-MM-DD HH:MM:SS" - inlocuim spatiul cu T ca Safari/iOS sa il parseze corect
function formatDataComentariu(isoStr) {
    if (!isoStr) return '';
    const d = new Date(isoStr.replace(' ', 'T'));
    if (isNaN(d.getTime())) return '';
    return d.toLocaleDateString('ro-RO', { day: '2-digit', month: '2-digit', year: 'numeric' }) +
           ' ' + d.toLocaleTimeString('ro-RO', { hour: '2-digit', minute: '2-digit' });
}

function comentariuHtml(c) {
    // Butonul de stergere apare doar pentru admini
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
        lista.innerHTML = COMENTARII_GOL_HTML;
        return;
    }
    lista.innerHTML = comentarii.map(comentariuHtml).join('');
}

async function trimiteComentariu(e) {
    e.preventDefault();
    const input = document.getElementById('comentariu-input');
    const eroare = document.getElementById('comentariu-eroare');
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const continut = input.value.trim();
    eroare.style.display = 'none';
    if (!continut) return;

    // Anti-dublu-submit: blocam butonul cat dureaza POST-ul
    if (submitBtn) submitBtn.disabled = true;

    try {
        const r = await globalApiFetch(`${window.APP_BASE_PATH}/api/comentarii/${comentariiState.id_lectie}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ continut })
        });

        // Sesiunea a expirat intre timp (logout in alt tab / cookie expirat) -> ascundem formul si afisam login
        if (r.status === 401) {
            comentariiState.user_id = null;
            document.getElementById('comentariu-form').style.display = 'none';
            document.getElementById('comentariu-login').style.display = '';
            throw new Error('Sesiunea a expirat. Te rog autentifică-te din nou.');
        }

        const json = await r.json();
        if (!r.ok || !json.success) throw new Error(json.eroare ?? 'Eroare server');

        // Stergem placeholder-ul "Niciun comentariu inca" daca era pe ecran
        const lista = document.getElementById('comentarii-lista');
        const placeholder = lista.querySelector('[data-placeholder="empty"]');
        if (placeholder) lista.innerHTML = '';
        lista.insertAdjacentHTML('afterbegin', comentariuHtml(json.data)); // cel mai nou comentariu sus
        input.value = '';
    } catch (err) {
        eroare.textContent = err.message;
        eroare.style.display = '';
    } finally {
        if (submitBtn) submitBtn.disabled = false;
    }
}

async function stergeComentariuClick(e) {
    const btn = e.target.closest('.comentariu-sterge'); // event delegation: filtram doar butoanele de stergere
    if (!btn) return;
    if (!confirm('Sigur ștergi comentariul?')) return;
    const id = btn.dataset.id;
    try {
        const r = await globalApiFetch(`${window.APP_BASE_PATH}/api/comentarii/${id}`, { method: 'DELETE' });
        const json = await r.json();
        if (!r.ok || !json.success) throw new Error(json.eroare ?? 'Eroare server');
        const el = document.querySelector(`.comentariu[data-id="${id}"]`);
        if (el) el.remove();
        // Daca lista a ramas goala, repunem placeholder-ul
        const lista = document.getElementById('comentarii-lista');
        if (!lista.querySelector('.comentariu')) {
            lista.innerHTML = COMENTARII_GOL_HTML;
        }
    } catch (err) {
        alert('Eroare: ' + err.message);
    }
}

// Tipurile de camp: 1=paragraf, 2=imagine, 3=sfat practic, 4=2 coloane (text/imagine pe fiecare)
function renderCamp(camp) {
    const id = `camp-${camp.id}`; // id-ul devine ancora pentru link-urile din cuprinsul sidebar-ului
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
            const col = camp.continut; // JSON deja decodat de API: { tip_stanga, text_stanga, img_stanga, tip_dreapta, ... }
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
    // Header: breadcrumb + badges + titlu + descriere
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
    // Buton test pentru mobile (pe desktop apare in sidebar). Daca exista deja attempt finalizat -> linkam rezultatul.
    const testMobileHtml = data.test_id
        ? (data.attempt_result_id
            ? `<a href="${window.APP_BASE_PATH}/test-result/${data.attempt_result_id}" class="buton-test buton-test-mobile">Vezi rezultatul testului</a>`
            : `<a href="${window.APP_BASE_PATH}/test/${data.test_id}" class="buton-test buton-test-mobile">Mergi la test</a>`)
        : '';

    document.getElementById('lectie-continut').innerHTML =
        `<div class="continut">${campuriHtml}</div>${momentHtml}${testMobileHtml}`;
}
// init() e apelat din pageshow (sus) -> nu il chemam direct aici, ca sa evitam dublu-fetch in cazul bfcache
