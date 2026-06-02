const apiPath = window.location.pathname.split('/').slice(0, 2).join('/') + '/api';
const currentUsername = document.getElementById('tabel-clasament')?.dataset.username ?? '';

function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function apiGet(cale) {
    const result = await globalApiFetch(apiPath + cale);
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
        if (tbody) {
            const tableRow = document.createElement('tr');
            const tableCell = document.createElement('td');
            tableCell.colSpan = 4;
            tableCell.style.textAlign = 'center';
            tableCell.style.color = '#c0392b';
            tableCell.textContent = err.message;
            tableRow.appendChild(tableCell);
            tbody.innerHTML = '';
            tbody.appendChild(tableRow);
            //tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;color:#c0392b">${err.message}</td></tr>`;
        }
    }
}

function renderClasament(randuri) {
    const tbody = document.getElementById('tbody-clasament');
    if (!tbody) return;

    const emoji = { 1: '🥇', 2: '🥈', 3: '🥉' };

    tbody.innerHTML = randuri.map((row, i) => {
        const pozitie = i + 1;
        const clasa = row.username === currentUsername ? 'rand-curent' : '';
        const pozTd = emoji[pozitie]
            ? `<span class="medalie-emoji">${emoji[pozitie]}</span>`
            : pozitie;
        const poza = row.poza_profil
            ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(row.poza_profil)}" alt="poza" class="poza-mica">`
            : `<div class="poza-mica-placeholder">${encodeHTML(row.username.charAt(0).toUpperCase())}</div>`;

        return `<tr class="${clasa}">
            <td class="pozitie">${pozTd}</td>
            <td><div class="utilizator">${poza}${encodeHTML(row.username)}</div></td>
            <td>${row.lectii_completate}</td>
            <td class="puncte">${row.puncte}</td>
        </tr>`;
    }).join('');
}

init();
