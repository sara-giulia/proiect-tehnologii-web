const apiPath = window.APP_BASE_PATH + '/api';
const currentUsername = document.getElementById('tabel-clasament')?.dataset.username ?? '';

async function apiGet(cale) {
    const result = await globalApiFetch(apiPath + cale);
    const response = await result.json().catch(() => null);
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response;
}

async function init() {
    const tbody = document.getElementById('tbody-clasament');
    try {
        const data = await apiGet('/clasament?limit=10');
        if (!Array.isArray(data)) throw new Error('Răspuns invalid: ' + JSON.stringify(data));
        renderClasament(data);

        // daca user-ul e logat si NU apare in top 10, ii afisam pozitia reala jos cu un separator
        if (currentUsername && !data.some(r => r.username === currentUsername)) {
            try {
                const me = await apiGet('/clasament/me');
                if (me && me.pozitie > data.length) appendUserCurent(me);
            } catch (e) {
                console.error('Nu am putut afla pozitia user-ului curent', e);
            }
        }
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
            ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(row.poza_profil)}" alt="poza" class="poza-mica">`
            : `<div class="poza-mica-placeholder">${encodeHTML(row.username.charAt(0).toUpperCase())}</div>`;

        return `<tr class="${clasa}">
            <td><div class="utilizator">${poza}<span class="utilizator-nume">${encodeHTML(row.username)}</span></div></td>
            <td class="pozitie">${pozTd}</td>
            <td>${row.lectii_completate}</td>
            <td class="puncte">${row.puncte}</td>
        </tr>`;
    }).join('');
}

function appendUserCurent(user) {
    const tbody = document.getElementById('tbody-clasament');
    if (!tbody) return;
    const poza = user.poza_profil
        ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
        : `<div class="poza-mica-placeholder">${encodeHTML(user.username.charAt(0).toUpperCase())}</div>`;
    tbody.insertAdjacentHTML('beforeend', `
        <tr class="rand-curent rand-pinned">
            <td><div class="utilizator">${poza}<span class="utilizator-nume">${encodeHTML(user.username)}</span> <span class="badge-tu">Tu</span></div></td>
            <td class="pozitie">${user.pozitie}</td>
            <td>${user.lectii_completate}</td>
            <td class="puncte">${user.puncte}</td>
        </tr>
    `);
}

init();
