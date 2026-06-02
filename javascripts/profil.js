const apiPath = window.location.pathname.split('/').slice(0, 2).join('/') + '/api';

// ── Helpers ───────────────────────────────────────────────────────────────────

function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function formatData(isoStr) {
    if (!isoStr) return '';
    const d = new Date(isoStr);
    return d.toLocaleDateString('ro-RO', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

async function apiGet(cale) {
    const result = await globalApiFetch(apiPath + cale);
    const response = await result.json().catch(() => null);
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response;
}

// ── Init ──────────────────────────────────────────────────────────────────────

async function init() {
    try {
        const data = await apiGet('/profil');
        if (!data || typeof data !== 'object') throw new Error('Răspuns invalid: ' + JSON.stringify(data));
        renderProfil(data);
    } catch (err) {
        console.error(err);
        const container = document.getElementById('statistici-container');
        if (container){
            const paragraph = document.createElement('p');  
            paragraph.textContent = err.message;
            paragraph.style.color = '#c0392b';
            container.innerHTML = '';
            container.appendChild(paragraph);
            
            //container.innerHTML = `<p style="color:#c0392b">${err.message}</p>`;
        }
    }
}

function renderProfil(data) {
    document.getElementById('display-username').textContent = data.username ?? '';
    document.getElementById('display-email').textContent = data.email ?? '';
    document.getElementById('display-luna').textContent = data.luna ?? '';

    if (data.rol !== 'admin') {
        renderStatistici(data);
        renderActivitate(data.activitate_recenta ?? []);
        renderProgres(data.progres_categorii ?? []);
    }
}

function renderStatistici(data) {
    const container = document.getElementById('statistici-container');
    if (!container) return;
    const items = [
        { numar: data.puncte,           label: 'puncte totale' },
        { numar: data.lectii_completate, label: 'lecții completate' },
        { numar: data.plante_castigate,  label: 'plante câștigate' },
        { numar: '#' + data.pozitie_clasament, label: 'poziție clasament' }
    ];
    container.innerHTML = '<div class="statistici-grid">' +
        items.map(i => `<div class="stat-card"><div class="stat-numar">${encodeHTML(i.numar)}</div><div class="stat-label">${encodeHTML(i.label)}</div></div>`).join('') +
        '</div>';
}

function renderActivitate(activitate) {
    const container = document.getElementById('activitate-container');
    if (!container || activitate.length === 0) return;
    container.innerHTML = '<div class="profil-sectiune"><h2 class="sectiune-titlu">Activitate recentă</h2>' +
        activitate.map(act =>
            `<div class="activitate-rand"><a href="/Proiect-Tehnologii-Web/lectie/${encodeHTML(act.slug)}" class="activitate-lectie">${encodeHTML(act.titlu)}</a><span class="activitate-data">${formatData(act.data_ultima_actualizare)}</span></div>`
        ).join('') +
        '</div>';
}

function renderProgres(progres) {
    const container = document.getElementById('progres-container');
    if (!container || progres.length === 0) return;
    container.innerHTML = '<div class="profil-sectiune"><h2 class="sectiune-titlu">Progres pe categorii</h2>' +
        progres.map(cat => {
            const procent = cat.total_lectii > 0 ? Math.round((cat.lectii_completate / cat.total_lectii) * 100) : 0;
            return `<div class="categorie-progres"><div class="categorie-info"><span class="categorie-nume">${encodeHTML(cat.nume)}</span><span class="categorie-cifre">${encodeHTML(cat.lectii_completate)}/${encodeHTML(cat.total_lectii)}</span></div><div class="progress-bar-container"><div class="progress-bar" style="width:${procent}%"></div></div></div>`;
        }).join('') +
        '</div>';
}

// ── UI ────────────────────────────────────────────────────────────────────────

function arataFormular() {
    document.getElementById('profil-date').classList.add('ascuns');
    document.getElementById('profil-form').classList.remove('ascuns');
}

function ascundeFormular() {
    document.getElementById('profil-date').classList.remove('ascuns');
    document.getElementById('profil-form').classList.add('ascuns');
    const mesaj = document.getElementById('mesaj-profil');
    mesaj.textContent = '';
    mesaj.className = '';
}

async function apiPut(cale, body) {
    const result = await globalApiFetch(apiPath + cale, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
    });
    const response = await result.json().catch(() => null);
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response;
}

function afiseazaMesaj(text, tip) {
    const div = document.getElementById('mesaj-profil');
    div.textContent = text;
    div.className = tip;
}

document.getElementById('btn-modifica-profil').addEventListener('click', arataFormular);
document.getElementById('btn-anuleaza-profil').addEventListener('click', ascundeFormular);

init();

document.addEventListener('submit', async function(e) {
    const form = e.target;

    if (form.id === 'form-info') {
        e.preventDefault();
        const username = form.username.value;
        const email = form.email.value;
        try {
            await apiPut('/profil', { username, email });
            document.getElementById('display-username').textContent = username;
            document.getElementById('display-email').textContent = email;
            document.getElementById('display-profil-nume').textContent = username;
            document.getElementById('nav-username').textContent = 'Contul meu: ' + username;
            form.username.value = username;
            form.email.value = email;
            afiseazaMesaj('Informațiile au fost actualizate!', 'succes');
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }

    } else if (form.id === 'form-parola') {
        e.preventDefault();
        const parola_noua = form.parola_noua.value;
        const parola_confirmare = form.parola_confirmare.value;
        if (parola_noua !== parola_confirmare) {
            afiseazaMesaj('Parolele nu coincid!', 'eroare');
            return;
        }
        try {
            await apiPut('/profil/parola', {
                parola_veche: form.parola_veche.value,
                parola_noua
            });
            afiseazaMesaj('Parola a fost actualizată!', 'succes');
            form.reset();
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }

    } else if (form.id === 'form-poza') {
        e.preventDefault();
        const formData = new FormData(form);
        try {
            const result = await globalApiFetch(apiPath + '/profil/photo', {
                method: 'POST',
                body: formData
            });
            const response = await result.json().catch(() => null);
            if (!result.ok) throw new Error(response?.eroare || 'Eroare server');
            const poza = response?.data?.poza;
            if (poza) {
                // înlocuiește placeholder-ul sau img-ul existent cu img nou
                const vechi = document.getElementById('img-profil');
                const img = document.createElement('img');
                img.src = '/Proiect-Tehnologii-Web/' + poza;
                img.alt = 'Poza profil';
                img.className = 'poza-profil';
                img.id = 'img-profil';
                vechi.replaceWith(img);
            }
            afiseazaMesaj('Poza a fost actualizată!', 'succes');
        } catch (err) {
            afiseazaMesaj(err.message, 'eroare');
        }
    }
});
