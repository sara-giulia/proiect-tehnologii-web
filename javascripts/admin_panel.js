const basePath = window.APP_BASE_PATH;
const apiPath  = basePath + '/api';

//Endpoint pentru preluarea datelor specifice adminului
const adminDataCall = '/admin-panel/me';

//Endpoint pentru preluarea lectiilor proprii
const lessonCall = '/admin-panel/lessons';

//Endpoint pentru preluarea celorlalte lectii
const otherLessonsCall = '/admin-panel/lessons/other';

//Endpoint pentru preluarea ciornelor de lectie proprii
const draftsCall = '/admin-panel/drafts';

//Endpoint pentru preluarea utilizatorilor
const userCall = '/admin-panel/users';

//Endpoint pentru preluarea utilizatorilor banati
const bannedUsersCall = '/admin-panel/users/banned';

//Endpoint pentru preluarea administratorilor de rang inferior
const adminCall = '/admin-panel/admins/inferior';

//Endpoint pentru preluarea tuturor administratorilor de pe pagina
const allAdminCall = '/admin-panel/admins'

//Endpoint pentru actualizarea rangului unui administrator
const updateRankCall = '/admin-panel/admins/rank';

//Endpoint pentru eliminarea unui administrator
const removeAdminCall = '/admin-panel/admins/remove';

//Endpoint pentru banarea unui utilizator
const banUserCall = '/admin-panel/users/ban';

//Endpoint pentru debanarea unui utilizator
const unbanUserCall = '/admin-panel/users/unban';

//Endpoint pentru stergerea unei lectii
const deleteLessonCall = '/admin-panel/lessons';

//Endpoint pentru stergerea unui test
const deleteTestCall = '/admin-panel/tests';

let ADMIN_RANK = 0;

//variabile utilizate pentru paginare
const MAX_PAGE_LENGTH  = 5;
const LEFT_ARROW = '<';
const RIGHT_ARROW = '>';

let paginaCurentaLectie = 0;
let paginiTotaleLectie = 0;
let listaLectii  = [];

let paginaCurentaUser = 0;
let paginiTotaleUser = 0;
let listaUtilizatori = [];

let paginaCurentaBannedUsers = 0;
let paginiTotaleBannedUsers = 0;
let listaBannedUsers = [];

let paginaCurentaDraft = 0;
let paginiTotaleDraft = 0;
let listaDrafts = [];

let paginaCurentaAdmin = 0;
let paginiTotaleAdmin = 0;
let listaAdmin = [];

let paginaCurentaAdminLow = 0;
let paginiTotaleAdminLow = 0;
let listaAdminiInferiori = [];

let paginaCurentaLectieOthers = 0;
let paginiTotaleLectieOthers = 0;
let listaLectiiOthers  = [];

//Functie helper pentru apelul unui entrypoint de tipul GET

async function apiGet(apiCall) {
    const result = await globalApiFetch(`${apiPath}${apiCall}`);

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

//Functie helper pentru apelul unui entrypoint de tipul PATCH

async function apiPatch(apiCall, body = {}) {
    const result = await globalApiFetch(`${apiPath}${apiCall}`, {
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

//Functie helper pentru apelul unui entrypoint de tipul DELETE

async function apiDelete(apiCall, body = {}) {
    const result = await globalApiFetch(`${apiPath}${apiCall}`, {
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

//Functie helper pentru gestionarea erorilor

function handleError(status, message) {
    console.log(status);
    console.log(message);
}

//Functie pentru instantierea paginii, incarcand toate datele disponibile, in functie de rang-ul adminului.

async function init() {
    const adminData = await apiGet(adminDataCall);
    ADMIN_RANK = Number(adminData.rank);

    loadLessons();
    loadDrafts();
    loadAllAdmins();

    if (ADMIN_RANK > 1) {
        loadUsers();
        loadBannedUsers();
        loadOtherLessons();
        loadAdmins();
    }
}

init();

/*
    Functie pentru incarcarea lectiilor. Lectiile vor fi paginate daca exista suficiente ( > MAX_PAGE_LENGTH).
    Lectiile se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH lectii deodata.
*/

async function loadLessons() {
    const container = document.getElementById('tabel-lectii');
    const lectii = await apiGet(lessonCall);

    if (lectii.length === 0) {
        container.innerHTML = '<p>Nu ai nicio lectie creata.</p>';
        return;
    }

    paginiTotaleLectie = Math.ceil(lectii.length / MAX_PAGE_LENGTH);
    listaLectii = lectii;

    if(paginaCurentaLectie>=paginiTotaleLectie){
        paginaCurentaLectie = paginiTotaleLectie-1;
    }

    container.innerHTML = '';

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */
    
    for(let indexElement = 0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        let lectie = listaLectii[paginaCurentaLectie * MAX_PAGE_LENGTH + indexElement];
        if (!lectie) {
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarei lectii. Va contine thumbnail-ul (daca exista, alta
            se pune unul default), titlul, categoria, dificultatea si actiunile disponibile.

            Actiunile de care un autor dispune asupra lectiilor proprii:
             - Vizualizarea paginii lectiei
             - Editarea lectiei
             - Adaugare/Eliminare de teste
             - Stergerea lectiei

        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${lectie.imagine_banner != '' ? 
            `<img src="${basePath}/${encodeHTML(lectie.imagine_banner)}" alt="poza" class="thumbnail-lectie ">` 
            :
             `<img src="${basePath}/images/misc/no_thumbnail.png" alt="poza" class="thumbnail-lectie">`}
            <p class="titlu">${encodeHTML(lectie.titlu)}</p>
            <p class="filler"></p>
            <p class="categorie">${encodeHTML(lectie.categorie) ?? '-'}</p>
            <p class="dificultate">${encodeHTML(lectie.dificultate)}</p>
            <div class="actiuni">
                <a href="${window.APP_BASE_PATH}/lectie/${encodeURIComponent(lectie.slug)}" class = "btn-link">Vezi lectie</a>
                <a href="${window.APP_BASE_PATH}/create-lesson/${lectie.id_lectie}" class="btn-link">Editează</a> 
            ${lectie.id_test === null ?  
                `<a href="${window.APP_BASE_PATH}/create-test/${lectie.id_lectie}" class="btn-link">+ Test</a>` 
                : 
                `<button class="btn-delete-test" onclick="deleteTest(${lectie.id_test})">- Test</button>`}
                <button class="btn-delete-lesson" onclick="deleteLesson(${lectie.id_lectie})">Sterge</button>
            </div>
        `;
        container.appendChild(div);
    };
    if(paginiTotaleLectie > 1 ){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaLectie==0 ? `disabled` : ``} 
                                                    onclick="previousLessonPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaLectie+1}/${paginiTotaleLectie==0 ? 0 : paginiTotaleLectie}</p>
            <button type="button" ${paginaCurentaLectie==paginiTotaleLectie-1 
                    ? `disabled` : ``} onclick="nextLessonPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de lectii proprii

async function nextLessonPage(){
    if(paginaCurentaLectie==paginiTotaleLectie-1){
        return;
    }
    paginaCurentaLectie++;
    loadLessons();
}

// Functie helper pentru randarea paginii anterioare de lectii proprii

async function previousLessonPage(){
    if(paginaCurentaLectie==0){
        return;
    }
    paginaCurentaLectie--;
    loadLessons();
}

/*
    Functie pentru incarcarea lectiilor celorlalti administratori, asupra caruia utilizatorul curent are drepturi.
    Lectiile vor fi paginate daca exista suficiente ( > MAX_PAGE_LENGTH).
    Lectiile se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH lectii deodata.
*/

async function loadOtherLessons() {
    const container = document.getElementById('tabel-lectii-others');
    const lectii = await apiGet(otherLessonsCall);

    if (lectii.length === 0) {
        container.innerHTML = '<p>Nu există lecții de administrat.</p>';
        return;
    }

    paginiTotaleLectieOthers = Math.ceil(lectii.length / MAX_PAGE_LENGTH);
    listaLectiiOthers = lectii;

    if(paginaCurentaLectieOthers>=paginiTotaleLectieOthers){
        paginaCurentaLectieOthers = paginiTotaleLectieOthers-1;
    }

    container.innerHTML = '';

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */
    
    for(let indexElement = 0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        let lectie = listaLectiiOthers[paginaCurentaLectieOthers * MAX_PAGE_LENGTH + indexElement];
        if (!lectie) {
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarei lectii. Va contine thumbnail-ul (daca exista, altfel
            se pune unul default), titlul, autorul, categoria, dificultatea si actiunile disponibile.

            Actiunile de care un administrator dispune asupra altori lectii
             - Vizualizarea paginii lectiei
             - Eliminare testelor
             - Stergerea lectiilor

        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${lectie.imagine_banner != '' ? 
            `<img src="${basePath}/${encodeHTML(lectie.imagine_banner)}" alt="poza" class="thumbnail-lectie ">` 
            :
             `<img src="${basePath}/images/misc/no_thumbnail.png" alt="poza" class="thumbnail-lectie">`}
            <p class="titlu">${encodeHTML(lectie.titlu)}</p>
            <p class="autor"><b>Autor:</b> ${encodeHTML(lectie.username)}</p>
            <p class="categorie">${encodeHTML(lectie.categorie) ?? '-'}</p>
            <p class="dificultate">${encodeHTML(lectie.dificultate)}</p>
            <div class="actiuni">
                <a href="${window.APP_BASE_PATH}/lectie/${encodeURIComponent(lectie.slug)}" class = "btn-link">Vezi lectie</a>
                <button class="btn-delete-test" 
                        onclick="deleteTest(${lectie.id_test})"
                        ${lectie.id_test === null ? `disabled` : ``}> - Test </button>
                <button class="btn-delete-lesson" onclick="deleteLesson(${lectie.id_lectie})">Sterge</button>
            </div>
        `;
        container.appendChild(div);
    };
    if(paginiTotaleLectieOthers > 1 ){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaLectieOthers==0 ? `disabled` : ``} 
                                                onclick="previousOtherLessonPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaLectieOthers+1}/${paginiTotaleLectieOthers==0 ? 0 : paginiTotaleLectieOthers}</p>
            <button type="button" ${paginaCurentaLectieOthers==paginiTotaleLectieOthers-1 
                    ? `disabled` : ``} onclick="nextOtherLessonPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de lectii ale altor administratori

async function nextOtherLessonPage(){
    if(paginaCurentaLectieOthers==paginiTotaleLectieOthers-1){
        return;
    }
    paginaCurentaLectieOthers++;
    loadOtherLessons();
}

// Functie helper pentru randarea paginii anterioare de lectii ale altor administratori

async function previousOtherLessonPage(){
    if(paginaCurentaLectieOthers==0){
        return;
    }
    paginaCurentaLectieOthers--;
    loadOtherLessons();
}

/*
    Functie pentru incarcarea ciornelor de lectii proprii. 
    Ciornele vor fi paginate daca exista suficiente ( > MAX_PAGE_LENGTH).
    Ciornele se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH ciorne deodata.
*/

async function loadDrafts() {
    const container = document.getElementById('tabel-drafturi');
    const drafturi = await apiGet(draftsCall);


    if (drafturi.length === 0) {
        container.innerHTML = '<p>Nu ai niciun draft.</p>';
        return;
    }

    paginiTotaleDraft = Math.ceil(drafturi.length / MAX_PAGE_LENGTH);
    listaDrafts = drafturi;

    if(paginaCurentaDraft>=paginiTotaleDraft){
        paginaCurentaDraft = paginiTotaleDraft-1;
    }
    

    container.innerHTML = '';

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */

    for(let indexElement = 0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        let draft = listaDrafts[paginaCurentaDraft * MAX_PAGE_LENGTH + indexElement];
        if (!draft) {
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarei ciorne de lectii. Va contine thumbnail-ul 
            (daca exista, altfel se pune unul default), titlul, categoria, dificultatea si actiunile disponibile.

            Actiunile de care un administrator dispune asupra propriilor ciorne
             - Editarea ciornei
             - Vizualizarea testului
             - Eliminarea/Adaugarea de teste
             - Stergerea ciornei

        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${draft.imagine_banner != '' ? 
            `<img src="${basePath}/${encodeHTML(draft.imagine_banner)}" alt="poza" class="thumbnail-lectie ">` 
            :
             `<img src="${basePath}/images/misc/no_thumbnail.png" alt="poza" class="thumbnail-lectie">`}
            <p class="titlu">${encodeHTML(draft.titlu)}</p>
            <p class="filler"></p>
            <p class="categorie">${encodeHTML(draft.categorie ?? '-')}</p>
            <p class="dificultate">${encodeHTML(draft.dificultate)}</p>
            <div class="actiuni">
                <a href="${window.APP_BASE_PATH}/create-lesson/${draft.id_draft}"
                                                            class="btn-edit">Editează</a>
                ${draft.id_test === null ?  
                `<a class="btn-link" aria-disabled="true">Vezi Test</a>
                <a href="${window.APP_BASE_PATH}/create-test/${draft.id_draft}" 
                    class="btn-link">+ Test</a>` 
                : 
                `<a href="${window.APP_BASE_PATH}/test/${draft.id_test}" 
                    class="btn-link">Vezi Test</a>
                <button class="btn-delete-test" 
                         onclick="deleteTest(${draft.id_test})">- Test</button>`}
                <button class="btn-delete-lesson" 
                        onclick="deleteLesson(${draft.id_draft})">Șterge</button>
            </div>
        `;
        container.appendChild(div);
    };

    if(paginiTotaleDraft > 1){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaDraft==0 ? `disabled` : ``} 
                                                    onclick="previousDraftPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaDraft+1}/${paginiTotaleDraft==0 ? 1 : paginiTotaleDraft}</p>
            <button type="button" ${paginaCurentaDraft==paginiTotaleDraft-1 ?  
                        `disabled` : ``} onclick="nextDraftPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de ciorne proprii

async function nextDraftPage(){
    if(paginaCurentaDraft==paginiTotaleDraft-1){
        return;
    }
    paginaCurentaDraft++;
    loadDrafts();
}

// Functie helper pentru randarea paginilor anterioare de ciorne proprii

async function previousDraftPage(){
    if(paginaCurentaDraft==0){
        return;
    }
    paginaCurentaDraft--;
    loadDrafts();
}

/*
    Functie pentru incarcarea utilizatorilor pe pagina.
    Utilizatorii vor fi paginati daca exista suficienti ( > MAX_PAGE_LENGTH).
    Utilizatorii se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH utilizatori deodata.
    Camp disponibil exclusiv utilizatorilor de rang  >= 2
*/

async function loadUsers() {
    const container = document.getElementById('tabel-useri');
    if (!container) return;

    const users = await apiGet(userCall);

    if (users.length === 0) {
        container.innerHTML = '<p>Nu exista utilizatori.</p>';
        return;
    }

    listaUtilizatori = users;
    paginiTotaleUser = Math.ceil(users.length/MAX_PAGE_LENGTH);

    if(paginaCurentaUser>=paginiTotaleUser){
        paginaCurentaUser = paginiTotaleUser-1;
    }

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */

    container.innerHTML = '';
    for(let indexElement= 0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        user = listaUtilizatori[paginaCurentaUser * MAX_PAGE_LENGTH + indexElement];
        if(!user){
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarui utilizator. Va contine poza de profil, username-ul,
            adresa de email, punctajul si actiunile disponibile de gestionare al utilizatorilor.

            Actiunile de care un administrator dispune asupra utilizatorilor
             - Banare
             - Promovare la administrator de rang 1

        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${user.poza_profil !== null ?
            `<img src="${window.APP_BASE_PATH}/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
            :
             `<div class="poza-mica-placeholder">${encodeHTML(user.username.charAt(0).toUpperCase())}</div>`}
            <p class="username">${encodeHTML(user.username)}</p>
            <p class="email">${encodeHTML(user.email)}</p>
            <p>${user.puncte} puncte</p>
            <div class="actiuni">
                <button class="btn-promote" onclick="updateRank(${user.id}, 1)">Adauga admin</button>
                <button class="btn-ban" onclick="banUser(${user.id})">Baneaza</button>
            </div>
        `;
        container.appendChild(div);
    };
    if(paginiTotaleUser > 1){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaUser==0 ? `disabled` : ``}
                                                     onclick="previousUserPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaUser+1}/${paginiTotaleUser==0 ? 1 : paginiTotaleUser}</p>
            <button type="button" ${paginaCurentaUser==paginiTotaleUser-1 ? `disabled` : ``}  onclick="nextUserPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de utilizatori

async function nextUserPage(){
    if(paginaCurentaUser==paginiTotaleUser-1){
        return;
    }
    paginaCurentaUser++;
    loadUsers();
}

// Functie helper pentru randarea paginii anterioare de utilizatori

async function previousUserPage(){
    if(paginaCurentaUser==0){
        return;
    }
    paginaCurentaUser--;
    loadUsers();
}

/*
    Functie pentru incarcarea utilizatorilor banati pe pagina
    Utilizatorii vor fi paginati daca exista suficienti ( > MAX_PAGE_LENGTH).
    Utilizatorii se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH utilizatori deodata.
    Camp disponibil exclusiv utilizatorilor de rang  >= 2
*/


async function loadBannedUsers() {
    const container = document.getElementById('tabel-bannedUsers');
    if (!container) return;

    const users = await apiGet(bannedUsersCall);

    if (users.length === 0) {
        container.innerHTML = '<p>Nu exista utilizatori banati.</p>';
        return;
    }

    listaBannedUsers = users;
    paginiTotaleBannedUsers = Math.ceil(users.length/MAX_PAGE_LENGTH);

    if(paginaCurentaBannedUsers>=paginiTotaleBannedUsers){
        paginaCurentaBannedUsers = paginiTotaleBannedUsers-1;
    }

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */

    container.innerHTML = '';
    for(let indexElement= 0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        const user = listaBannedUsers[paginaCurentaBannedUsers * MAX_PAGE_LENGTH + indexElement];
        if(!user){
            break;
        }

        
        /*
            Se construieste dinamic fiecare rand asociat fiecarui utilizator banat. Va contine poza de profil,
            username-ul, adresa de email, punctajul si actiunile disponibile de gestionare al utilizatorilor banati.

            Actiunile de care un administrator dispune asupra utilizatorilor banati
             - Debanare

        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${user.poza_profil !== null ?
            `<img src="${window.APP_BASE_PATH}/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
            :
             `<div class="poza-mica-placeholder">${encodeHTML(user.username.charAt(0).toUpperCase())}</div>`}
            <p class="username">${encodeHTML(user.username)}</p>
            <p class="email">${encodeHTML(user.email)}</p>
            <p>${user.puncte} puncte</p>
            <div class="actiuni">
                <button class="btn-unban" onclick="unbanUser(${user.id})">Restaureaza</button>
            </div>
        `;
        container.appendChild(div);
    };
    if(paginiTotaleBannedUsers > 1){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaBannedUsers==0 ? `disabled` : ``}
              onclick="previousBannedUserPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaBannedUsers+1}/${paginiTotaleBannedUsers==0 ? 1 : paginiTotaleBannedUsers}</p>
            <button type="button" ${paginaCurentaBannedUsers==paginiTotaleBannedUsers-1 ?
                 `disabled` : ``}  onclick="nextBannedUserPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de utilizatori banati

async function nextBannedUserPage(){
    if(paginaCurentaBannedUsers==paginiTotaleBannedUsers-1){
        return;
    }
    paginaCurentaBannedUsers++;
    loadBannedUsers();
}

// Functie helper pentru randarea paginii anterioare de utilizatori banati

async function previousBannedUserPage(){
    if(paginaCurentaBannedUsers==0){
        return;
    }
    paginaCurentaBannedUsers--;
    loadBannedUsers();
}

/*
    Functie pentru incarcarea tutoror administratorilor pe pagina
    Administratorii vor fi paginati daca exista suficienti ( > MAX_PAGE_LENGTH).
    Administratorii se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH utilizatori deodata.
*/

async function loadAllAdmins() {
    const container = document.getElementById('tabel-administratori');
    if (!container) return;

    const admini = await apiGet(allAdminCall);

    if (admini.length === 0) {
        container.innerHTML = '<p>Nu exista admini pe site.</p>';
        return;
    }

    listaAdmin = admini;
    paginiTotaleAdmin = Math.ceil(admini.length/MAX_PAGE_LENGTH);

    if(paginaCurentaAdmin>=paginiTotaleAdmin){
        paginaCurentaAdmin = paginiTotaleAdmin-1;
    }

    container.innerHTML = '';

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */

    for(let indexElement=0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        const admin = listaAdmin[paginaCurentaAdmin * MAX_PAGE_LENGTH + indexElement];
        if(!admin){
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarui administrator. Va contine poza de profil,
            username-ul, adresa de email, punctajul si rangul administratorului
        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${admin.poza_profil !== null ?
            `<img src="${window.APP_BASE_PATH}/${encodeHTML(admin.poza_profil)}" alt="poza" class="poza-mica">`
            :
            `<div class="poza-mica-placeholder">${encodeHTML(admin.username.charAt(0).toUpperCase())}</div>`}
            <p class="username">${encodeHTML(admin.username)}</p>
            <p class="email">${encodeHTML(admin.email)}</p>
            <span class="badge">Rang ${admin.rank}</span>
        `;
        container.appendChild(div);
    };
    if(paginiTotaleAdmin > 1){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaAdmin==0 ? `disabled` : ``}
                                                    onclick="previousAdminPage()">${LEFT_ARROW}</button>
            <p class="page-info">Pagina ${paginaCurentaAdmin+1}/${paginiTotaleAdmin==0 ? 1 : paginiTotaleAdmin}</p>
            <button type="button" ${paginaCurentaAdmin==paginiTotaleAdmin-1
                        ? `disabled` : ``} onclick="nextAdminPage()">${RIGHT_ARROW}</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de administratori

async function nextAdminPage(){
    if(paginaCurentaAdmin==paginiTotaleAdmin-1){
        return;
    }
    paginaCurentaAdmin++;
    loadAllAdmins();
}

// Functie helper pentru randarea paginii anterioare de administratori

async function previousAdminPage(){
    if(paginaCurentaAdmin==0){
        return;
    }
    paginaCurentaAdmin--;
    loadAllAdmins();
}

/*
    Functie pentru incarcarea tutoror administratorilor de rang inferior pe pagina
    Administratorii vor fi paginati daca exista suficienti ( > MAX_PAGE_LENGTH).
    Administratorii se salveaza intr-un array si se randeaza maxim MAX_PAGE_LENGTH utilizatori deodata.
    Disponibila exclusiv administratorilor de rang >= 2
*/

async function loadAdmins() {
    const container = document.getElementById('tabel-admini');
    if (!container) return;

    const admini = await apiGet(adminCall);

    if (admini.length === 0) {
        container.innerHTML = '<p>Nu exista admini pe care sa-i poti administra.</p>';
        return;
    }

    listaAdminiInferiori = admini;
    paginiTotaleAdminLow = Math.ceil(admini.length/MAX_PAGE_LENGTH);

    if(paginaCurentaAdminLow>=paginiTotaleAdminLow){
        paginaCurentaAdminLow = paginiTotaleAdminLow-1;
    }

    container.innerHTML = '';

    /*
        Randarea paginii are loc pana la numarul maxim permis de elemente pe o pagina sau pana cand nu mai exista
        alte elemente de randat.
    */

    for(let indexElement=0; indexElement < MAX_PAGE_LENGTH; indexElement++){
        const admin = listaAdminiInferiori[paginaCurentaAdminLow * MAX_PAGE_LENGTH + indexElement];
        if(!admin){
            break;
        }

        /*
            Se construieste dinamic fiecare rand asociat fiecarui aministrator inferor. Va contine poza de profil,
            username-ul, adresa de email, punctajul, rangul si actiunile disponibile de gestionare al adminilor
            de rang inferior

            Actiunile de care un administrator dispune asupra administratorilor de rang inferior
             - Eliminarea unui administor
             - Scadere/Cresterea rangului (exclusiv adminilor de rang 3)
        
        */

        const div = document.createElement('div');
        div.className = 'rand';
        div.innerHTML = `
            ${admin.poza_profil !== null ?
            `<img src="${window.APP_BASE_PATH}/${encodeHTML(admin.poza_profil)}" alt="poza" class="poza-mica">`
            :
            `<div class="poza-mica-placeholder">${encodeHTML(admin.username.charAt(0).toUpperCase())}</div>`}
            <p class="username">${encodeHTML(admin.username)}</p>
            <p class="email">${encodeHTML(admin.email)}</p>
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
    };
    if(paginiTotaleAdminLow  > 1){
        const divPage = document.createElement('div');
        divPage.className = 'paginare';
        divPage.innerHTML = `
            <button type="button" ${paginaCurentaAdminLow==0 ? `disabled` : ``}
                                                            onclick="previousLowAdminPage()">←</button>
            <p class="page-info">Pagina ${paginaCurentaAdminLow+1}/${paginiTotaleAdminLow==0 ? 1 : paginiTotaleAdminLow}</p>
            <button type="button"  ${paginaCurentaAdminLow==paginiTotaleAdminLow-1
                                 ? `disabled` : ``} onclick="nextLowAdminPage()">→</button>
        `;
        container.appendChild(divPage);
    }
}

// Functie helper pentru randarea urmatoarei pagini de administratori inferiori

async function nextLowAdminPage(){
    if(paginaCurentaAdminLow==paginiTotaleAdminLow-1){
        return;
    }
    paginaCurentaAdminLow++;
    loadAdmins();
}

// Functie helper pentru randarea paginii anterioare de administratori inferiori

async function previousLowAdminPage(){
    if(paginaCurentaAdminLow==0){
        return;
    }
    paginaCurentaAdminLow--;
    loadAdmins();
}

/*
    Functie helper pentru actualizarea rangului de admin al unui utilizator. Administratorul este obligat de a confirma
    actiunea, pentru a preveni schimbari de rang accidentale.

*/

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
        loadAllAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

/*
    Functie helper pentru eliminarea rolului de administrator al unui utilziat. Administratorul este obligat de a 
    confirma actiunea, pentru a preveni eliminari accidentale

*/

async function removeAdmin(targetId) {
    if (!confirm('Ești sigur că dorești să elimini acest admin?')) return;

    try {
        await apiPatch(removeAdminCall, { target_id: targetId });
        loadUsers();
        loadAdmins();
        loadAllAdmins();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

/*
    Functie helper pentru banarea unui utilizator. Administratorul este obligat de a confirma actiunea, pentru a 
    preveni banari accidentale

*/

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

/*
    Functie helper pentru debanarea unui utilizator. Administratorul este obligat de a confirma actiunea, pentru a 
    preveni debanari accidentale

*/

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

/*
    Functie helper pentru stergerea unei lectii. Administratorul este obligat de a confirma actiunea, pentru a preveni
    stergeri accidentale. Totodata, o lectie stearsa nu poate fi restaurata, deci o confirmare a actiunii este mai mult
    decat necesara.

*/

async function deleteLesson(targetId) {
    if (!confirm('Esti sigur vrei sa stergi lectia?')) return;

    try {
        await apiDelete(deleteLessonCall, { target_id: targetId });
        loadLessons();
        loadOtherLessons();
        loadDrafts();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

/*
    Functie helper pentru stergerea unui test. Administratorul este obligat de a confirma actiunea, pentru a preveni
    stergeri accidentale. Totodata, un test sters nu poate fi restaurat, deci o confirmare a actiunii este mai mult
    decat necesara.

*/

async function deleteTest(targetId) {
    if (!confirm('Esti sigur vrei sa stergi testul?')) return;

    try {
        await apiDelete(deleteTestCall, { target_id: targetId });
        loadLessons();
        loadOtherLessons();
        loadDrafts();
    } catch (exception) {
        handleError(null, exception.message);
    }
}

// Functie helper pentru encodarea caracterelor speciale HTML pentru a preveni injectii XSS


function encodeHTML(str) {
    if(str==null){
        return "";
    }
    //Construieste un dictionar care traduce caracterele special HTML in forma lor special encodata
  const encodedCharacters = {
    '&': '&amp;',
    '<': '&lt;',    
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  };

  //inlocuieste caracterele specifice la nivel (g)lobal cu echivalentul din map
  return str.replace(/[&<>"']/g, function(character) { return encodedCharacters [character]; });
}
