const apiPath = window.location.pathname.split('/').slice(0, 2).join('/') + '/api';
const currentUsername = document.getElementById('tabel-clasament')?.dataset.username ?? '';

function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function apiGet(cale) {
    const result = await fetch(apiPath + cale);
    const response = await result.json().catch(() => null);
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response;
}

async function init() {
    const tbody = document.getElementById('tbody-clasament');
    try {
        const data = await apiGet('/clasament?limit=50');
        if (!Array.isArray(data)) throw new Error('Răspuns invalid: ' + JSON.stringify(data));
        renderClasament(data);
    } catch (err) {
        console.error(err);
        if (tbody) tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;color:#c0392b">${err.message}</td></tr>`;
    }
}

function renderClasament(randuri) {
    const tbody = document.getElementById('tbody-clasament');
    if (!tbody) return;

    const medalii = { 1: 'aur', 2: 'argint', 3: 'bronz' };

    tbody.innerHTML = randuri.map((row, i) => {
        const pozitie = i + 1;
        const clasa = row.username === currentUsername ? 'rand-curent' : '';
        const medalClass = medalii[pozitie] ?? '';
        const pozTd = medalClass
            ? `<span class="medalie ${medalClass}">${pozitie}</span>`
            : pozitie;
        const poza = row.poza_profil
            ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(row.poza_profil)}" alt="poza" class="poza-mica">`
            : `<div class="poza-mica-placeholder">${encodeHTML(row.username.charAt(0).toUpperCase())}</div>`;

        return `<tr class="${clasa}">
            <td class="pozitie">${pozTd}</td>
            <td class="utilizator">${poza}${encodeHTML(row.username)}</td>
            <td>${row.lectii_completate}</td>
            <td class="puncte">${row.puncte}</td>
        </tr>`;
    }).join('');
}

init();
