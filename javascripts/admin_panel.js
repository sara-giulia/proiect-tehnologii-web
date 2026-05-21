const basePath = window.location.pathname.split('/').slice(0, 2).join('/');
const apiPath  = basePath + '/api';

const adminDataCall = '/admin-panel/me';
const lessonCall = '/admin-panel/lessons';
const draftsCall = '/admin-panel/drafts';
const userCall = '/admin-panel/users';
const bannedUsersCall = '/admin-panel/users/banned';
const adminCall = '/admin-panel/admins';

const updateRankCall = '/admin-panel/admins/rank';
const removeAdminCall = '/admin-panel/admins/remove';
const banUserCall = '/admin-panel/users/ban';
const unbanUserCall = '/admin-panel/users/unban';
const deleteLessonCall = '/admin-panel/lessons';

let ADMIN_RANK = 0;

async function apiGet(apiCall) {
    const result = await fetch(`${apiPath}${apiCall}`);

    let response = null;
    try {
        response = await result.json();
    } catch (exception) {
        response = null;
    }

    if (!result.ok) {
        throw new Error(response?.message || response?.eroare || 'Eroare server: ' + result.status);
    }

    return response?.data ?? response;
}

async function apiPatch(apiCall, body = {}) {
    const result = await fetch(`${apiPath}${apiCall}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(body)
    });

    let response = null;
    try {
        response = await result.json();
    } catch (exception) {
        response = null;
    }

    if (!result.ok) {
        throw new Error(response?.message || response?.eroare || 'Eroare server: ' + result.status);
    }

    return response?.data ?? response;
}

async function apiDelete(apiCall, body = {}) {
    const result = await fetch(`${apiPath}${apiCall}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(body)
    });

    let response = null;
    try {
        response = await result.json();
    } catch (exception) {
        response = null;
    }

    if (!result.ok) {
        throw new Error(response?.message || response?.eroare || 'Eroare server: ' + result.status);
    }

    return response?.data ?? response;
}

function handleError(status, message) {
    console.log(status);
    console.log(message);
}

async function init() {
    const adminData = await apiGet(adminDataCall);
    ADMIN_RANK = Number(adminData.rank);

    loadLessons();
    loadDrafts();

    if (ADMIN_RANK > 1) {
        loadUsers();
        loadBannedUsers();
    }

    if (ADMIN_RANK > 2) {
        loadAdmins();
    }
}

init();

async function loadLessons() {
    const container = document.getElementById('tabel-lectii');
    const lectii = await apiGet(lessonCall);

    if (lectii.length === 0) {
        container.innerHTML = '<p>Nu ai nicio lectie creata.</p>';
        return;
    }

    container.innerHTML = '';
    lectii.forEach(lectie => {
        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            <p class="titlu">${lectie.titlu}</p>
            <p class="categorie">${lectie.categorie ?? '-'}</p>
            <p class="dificultate">${lectie.dificultate}</p>
            <div class="actiuni">
                <a href="/Proiect-Tehnologii-Web/create-test" class="btn-test">+ Test</a>
                <button class="btn-delete-lesson" onclick="deleteLesson(${lectie.id})">Sterge</button>
            </div>
        `;
        container.appendChild(div);
    });
}

async function loadDrafts() {
    const container = document.getElementById('tabel-drafturi');
    const drafturi = await apiGet(draftsCall);

    if (drafturi.length === 0) {
        container.innerHTML = '<p>Nu ai niciun draft.</p>';
        return;
    }

    container.innerHTML = '';
    drafturi.forEach(draft => {
        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            <p class="titlu">${draft.titlu}</p>
            <p class="categorie">${draft.categorie ?? '-'}</p>
            <p class="dificultate">${draft.dificultate}</p>
            <a href="/Proiect-Tehnologii-Web/create-lesson.php?action=renderTemplate&id=${draft.id}" 
               class="btn-edit">Continua editarea</a>
        `;
        container.appendChild(div);
    });
}

async function loadUsers() {
    const container = document.getElementById('tabel-useri');
    if (!container) return;

    const users = await apiGet(userCall);

    if (users.length === 0) {
        container.innerHTML = '<p>Nu exista utilizatori.</p>';
        return;
    }

    container.innerHTML = '';
    users.forEach(user => {
        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            <p>${user.username}</p>
            <p>${user.email}</p>
            <p>${user.puncte} puncte</p>
            <div class="actiuni">
                <button class="btn-promote" onclick="updateRank(${user.id}, 1)">Adauga admin rang 1</button>
                ${ADMIN_RANK > 2 ? 
                    `<button class="btn-promote" onclick="updateRank(${user.id}, 2)">Adauga admin rang 2</button>` 
                    : ''}
                <button class="btn-ban" onclick="banUser(${user.id})">Baneaza</button>
            </div>
        `;
        container.appendChild(div);
    });
}

async function loadBannedUsers() {
    const container = document.getElementById('tabel-bannedUsers');
    if (!container) return;

    const users = await apiGet(bannedUsersCall);

    if (users.length === 0) {
        container.innerHTML = '<p>Nu exista utilizatori banati.</p>';
        return;
    }

    container.innerHTML = '';
    users.forEach(user => {
        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            <p>${user.username}</p>
            <p>${user.email}</p>
            <p>${user.puncte} puncte</p>
            <div class="actiuni">
                <button class="btn-unban" onclick="unbanUser(${user.id})">Restaureaza</button>
            </div>
        `;
        container.appendChild(div);
    });
}

async function loadAdmins() {
    const container = document.getElementById('tabel-admini');
    if (!container) return;

    try {
        const admini = await apiGet(adminCall);

        if (admini.length === 0) {
            container.innerHTML = '<p>Nu exista admini pe care sa-i poti administra.</p>';
            return;
        }

        container.innerHTML = '';
        admini.forEach(admin => {

            const div = document.createElement('div');
            div.className = 'rand';
            div.innerHTML = `
                <p>${admin.username}</p>
                <p>${admin.email}</p>
                <span class="badge">Rang ${admin.rank}</span>
                <div class="actiuni">
                    ${(ADMIN_RANK > 2 && admin.rank === 1) ? 
                        `<button class="btn-promote" onclick="updateRank(${admin.id}, 2)">Creste rang</button>` 
                        : ''}
                    ${(ADMIN_RANK > 2 && admin.rank === 2) ? 
                        `<button class="btn-demote" onclick="updateRank(${admin.id}, 1)">Scade rang</button>` 
                        : ''}
                    <button class="btn-remove" onclick="removeAdmin(${admin.id})">Elimina</button>
                </div>
            `;
            container.appendChild(div);
        });

    } catch (err) {
        container.innerHTML = `<p class="eroare">${err.message}</p>`;
    }
}

async function updateRank(targetId, newRank) {
    if (!confirm(`Esti sigur ca doresti promovarea utilizatorului la admin de rang ${newRank}?`)) {
        return;
    }

    try {
        await apiPatch(updateRankCall, {
            target_id: targetId,
            new_rank: newRank
        });

        loadUsers();
        loadAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

async function removeAdmin(targetId) {
    if (!confirm('Esti sigur ca doresti sa elimini acest admin?')) return;

    try {
        await apiPatch(removeAdminCall, { target_id: targetId });
        loadUsers();
        loadAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

async function banUser(targetId) {
    if (!confirm('Esti sigur ca vrei sa banezi acest utilizator?')) return;

    try {
        await apiPatch(banUserCall, { target_id: targetId });
        loadUsers();
        loadBannedUsers();
        loadAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

async function unbanUser(targetId) {
    if (!confirm('Esti sigur ca vrei sa restaurezi acest utilizator?')) return;

    try {
        await apiPatch(unbanUserCall, { target_id: targetId });
        loadUsers();
        loadBannedUsers();
        loadAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

async function deleteLesson(targetId) {
    if (!confirm('Esti sigur vrei sa stergi lectia?')) return;

    try {
        await apiDelete(deleteLessonCall, { target_id: targetId });
        loadLessons();
    } catch (exception) {
        handleError(null, exception.message);
    }
}