// Pagina /clasament — afiseaza top 10 utilizatori dupa puncte, plus randul user-ului logat daca nu e in top
// Datele vin din /api/clasament (top N) si /api/clasament/me (pozitia user-ului curent)
// Pagina e PUBLICA — guest vede topul, dar fara randul pinned (n-are user logat)

const apiPath = window.APP_BASE_PATH + '/api';
// data-username e setat in template din PHP (ProfilView/ClasamentView -> nav.tpl); gol pentru guest
// Folosit ca sa stim cine e user-ul curent si sa-i evidentiem randul cu clasa .rand-curent
const currentUsername = document.getElementById('tabel-clasament')?.dataset.username ?? '';

// Wrapper peste fetch pentru GET — parseaza JSON si arunca eroare daca raspunsul nu e OK
async function apiGet(cale) {
    const result = await globalApiFetch(apiPath + cale);
    const response = await result.json().catch(() => null); // catch -> null daca raspunsul nu e JSON valid
    if (!result.ok) throw new Error(response?.eroare || 'Eroare server: ' + result.status);
    return response?.data ?? response; // API-ul intoarce {success, data}; ?? response = fallback la raspuns brut
}

// Entry point — chemat la final cu init()
async function init() {
    const tbody = document.getElementById('tbody-clasament');
    try {
        // Etapa 1: top N utilizatori (default 10 pe server)
        const data = await apiGet('/clasament?limit=10');
        if (!Array.isArray(data)) throw new Error('Răspuns invalid: ' + JSON.stringify(data));
        renderClasament(data);

        // Etapa 2: pozitia user-ului curent — DOAR daca e logat SI nu apare deja in top 10
        // Optimizare: evitam o cerere inutila daca user-ul e deja vizibil in tabel
        if (currentUsername && !data.some(r => r.username === currentUsername)) {
            try {
                const me = await apiGet('/clasament/me');
                // Safeguard suplimentar: me poate fi null (admin) sau pozitia poate fi <= data.length din race conditions
                // Apendam doar daca pozitia e cu adevarat in afara top-ului afisat
                if (me && me.pozitie > data.length) appendUserCurent(me);
            } catch (e) {
                // Esecul aici nu e fatal — top 10 oricum s-a afisat. Doar log in consola.
                console.error('Nu am putut afla pozitia user-ului curent', e);
            }
        }
    } catch (err) {
        // Eroare la /api/clasament (etapa 1) — inlocuim tabelul cu un singur rand de eroare
        // Construim cu createElement (nu innerHTML) ca err.message sa nu fie interpretat ca HTML (anti-XSS)
        console.error(err);
        if (tbody) {
            const tableRow = document.createElement('tr');
            const tableCell = document.createElement('td');
            tableCell.colSpan = 4; // umple toate 4 coloanele tabelului
            tableCell.style.textAlign = 'center';
            tableCell.style.color = '#c0392b';
            tableCell.textContent = err.message;
            tableRow.appendChild(tableCell);
            tbody.innerHTML = '';
            tbody.appendChild(tableRow);
        }
    }
}

// Construieste randurile pentru top N — apelat cu array-ul de la /api/clasament
function renderClasament(randuri) {
    const tbody = document.getElementById('tbody-clasament');
    if (!tbody) return;

    // Lookup pentru medalii — pozitiile 1/2/3 primesc emoji, restul afiseaza doar numarul
    const emoji = { 1: '🥇', 2: '🥈', 3: '🥉' };

    // map() construieste array-ul de stringuri <tr>, join('') le concateneaza
    tbody.innerHTML = randuri.map((row, i) => {
        const pozitie = i + 1; // i e 0-based din enumerare, pozitia umana e 1-based
        // Daca randul e al user-ului curent (logat), primeste clasa .rand-curent pentru highlight verde-pal
        const clasa = row.username === currentUsername ? 'rand-curent' : '';
        // Pozitie: emoji pentru top 3, numar simplu pentru restul
        const pozTd = emoji[pozitie]
            ? `<span class="medalie-emoji">${emoji[pozitie]}</span>`
            : pozitie;
        // Avatar: poza reala daca exista, altfel placeholder cu prima litera uppercase din username
        // Logica duplicata in appendUserCurent — candidat de refactor in renderPoza(row) helper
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

// Adauga un rand suplimentar la finalul tabelului cu pozitia user-ului curent
// Apelat doar cand user-ul logat NU e in top 10 — randul are clasa .rand-pinned cu separator vizual deasupra
function appendUserCurent(user) {
    const tbody = document.getElementById('tbody-clasament');
    if (!tbody) return;
    // Aceeasi logica de avatar ca in renderClasament — duplicata, candidat de refactor
    const poza = user.poza_profil
        ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
        : `<div class="poza-mica-placeholder">${encodeHTML(user.username.charAt(0).toUpperCase())}</div>`;
    // insertAdjacentHTML('beforeend', ...) = adauga la finalul tbody-ului fara sa stearga randurile existente
    // Badge "Tu" e adaugat in fata numelui — semnal vizual ca asta esti tu in clasament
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
