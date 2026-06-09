// =====================================================================
// === 1. CONSTANTE GLOBALE ============================================
// =====================================================================

const base_path = window.APP_BASE_PATH;             // URL de baza al aplicatiei (ex: "/proiect"), setat pe window din template-ul PHP
const apiPath = base_path + "/api";                 // Prefix pt endpoint-uri API (ex: "/proiect/api")
const lessonApiPath = "/create-lesson";             // Sub-path pt endpoint-urile lectiei


// =====================================================================
// === 2. STATE GLOBAL =================================================
// =====================================================================

let clickedActiune = 'draft';                       // Ce buton de submit a fost apasat (publicata/draft). Default = draft (defensive)
let previewTimer = null;                            // ID-ul setTimeout-ului curent pt debounce-ul de preview


// =====================================================================
// === 3. HELPERS / UTILS (functii pure, fara side effects pe DOM global)
// =====================================================================

// Afiseaza mesaj de eroare in span-ul din .formular si scroll la el ca user-ul sa-l vada
function showEroare(msg) {
    const eroareEl = document.querySelector('.formular > span');            // <span> dedicat erorilor (langa titlu form)
    if (eroareEl) {                                                         // Defensive: poate lipsi din DOM
        eroareEl.textContent = msg;                                         // textContent (nu innerHTML) - safe contra XSS
        eroareEl.style.display = 'inline';                                  // Era ascuns initial (display:none in template)
        eroareEl.scrollIntoView({ behavior: 'smooth', block: 'center' });   // Scroll la el ca userul sa-l vada
    }
}

// Construieste URL-ul absolut pentru o imagine
function imagePathForPreview(path) {
    if(!path) return '';                                                    // Lipseste -> string gol

    if(path.startsWith('blob:') || path.startsWith('/')) {                  // blob: = local in RAM,  / = path absolut deja
        return path;                                                        // Le returnam ca atare
    }

    return `${base_path}/${path}`;                                          // Path relativ (ex: "images/lectii/x.jpg") -> prefix base
}

// Whitelist URL-uri permise in <img src> - blocheaza data:, javascript:, http://evil.com... injectate prin form
function isSafeImageUrl(url) {
    if (!url) return false;                                                 // Gol -> nu randam

    return url.startsWith('blob:')                                          // blob: (upload local) OK
        || url.startsWith('/')                                              // path absolut OK (ex: "/proiect/images/...")
        || url.startsWith('images/');                                       // path relativ catre folder-ul images/ OK
}

// Ia valoarea la index dintr-un container care POATE fi array sau object
// PHP echo-back-ul ne poate intoarce $_POST['col_stanga_imagine_existenta'] ca array indexat sau ca object (cu chei string)
function getIndexedValue(value, index) {
    if(!value) return '';                                                   // Null/undefined/string gol

    if(Array.isArray(value)) {                                              // Array clasic [val0, val1, ...]
        return value[index] || '';
    }

    if(typeof value === 'object') {                                         // Object {"0": val0, "1": val1, ...}
        return value[String(index)] || '';                                  // Cheile sunt string in JS obj
    }

    return '';                                                              // Scalar - nu putem indexa, returnam gol
}


// =====================================================================
// === 4. PREVIEW LIVE =================================================
// =====================================================================

// Debounce: la tastare rapida facem UN singur POST dupa ce userul se opreste 250ms
function actualizeazaPreview() {
    clearTimeout(previewTimer);                                             // Anulam timer-ul anterior (daca exista)
    previewTimer = setTimeout(actualizeazaPreviewNow, 250);                 // Programam apel real dupa 250ms
}

// Strange tot form-ul si trimite la /preview - server-ul ne reflecta exact ce avem
function actualizeazaPreviewNow() {
    const date = new FormData();                                                                                                // Container nou pt ce trimitem
    document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(input => {    // Toate field-urile vizibile...
        date.append(input.name, input.value);                                                                                   // ...le adaugam cu name=value
    });
    document.querySelectorAll('#formLectie input[type="hidden"]').forEach(input => {                                            // Si hidden inputs (numar_campuri[], imagine_existenta_X etc.)
        date.append(input.name, input.value);
    });

    // Imaginile noi sunt blob: URL-uri (in RAM) - nu pot fi trimise prin POST direct. Le pasam ca string cu cheie speciala.
    let imgIdx = 0;                                                                                 // Contor pt imagini standalone (tip 2)
    document.querySelectorAll('#formLectie input[name="imageField[]"]').forEach((input) => {        // Toate input-urile de imagine
        if (input.dataset.previewUrl) {                                                             // Doar daca a fost incarcata o imagine
            date.append('img_preview_' + imgIdx, input.dataset.previewUrl);                         // Cheia "img_preview_0", "img_preview_1"...
        }
        imgIdx++;                                                                                   // Incrementam mereu (chiar daca lipseste blob) ca indexul sa fie sincron cu PHP
    });

    // Analog pt sectiunile 2col (tip 4) - dar cu coloane stanga/dreapta
    let colIdx = 0;                                                                                 // Contor pe sectiune (nu pe coloana)
    document.querySelectorAll('.sectiune-2col').forEach(sectiune => {                               // Fiecare sectiune 2col
        sectiune.querySelectorAll('.coloana').forEach((coloana, i) => {                             // Cele 2 coloane din ea
            const parte = i === 0 ? 'stanga' : 'dreapta';                                           // i=0 stanga, i=1 dreapta
            const fileInput = coloana.querySelector('input[type="file"]');                          // Input-ul de imagine (poate fi ascuns daca tip=text)
            if (fileInput && fileInput.dataset.previewUrl) {                                        // Doar daca s-a uploadat ceva
                date.append('col_' + parte + '_imagine_preview_' + colIdx, fileInput.dataset.previewUrl);
            }
        });
        colIdx++;                                                                                   // O data per sectiune
    });

    globalApiFetch(apiPath + lessonApiPath + '/preview', {                                          // POST la /preview - server-ul doar reflecta inapoi $_POST
        method: 'POST',
        body: date
    })
    .then(r => r.json())                                                                            // Raspuns = JSON cu tot ce am trimis
    .then(data => renderPreview(data));                                                             // Trecem la render
}

// Construieste HTML-ul preview-ului din datele intoarse de /preview. encodeHTML peste tot pentru XSS-safety
function renderPreview(data) {
    const container = document.getElementById('preview-continut');          // Div-ul unde scriem preview-ul
    let html = '';                                                          // Acumulator HTML

    const titlu = encodeHTML(data.title || '');                             // encodeHTML = escapa caractere XSS (din global.js)
    const descriere = encodeHTML(data.descriere || '');
    const dificultate = encodeHTML(data.difficulty || '');

    if(titlu) html += `<h1>${titlu}</h1>`;                                  // Doar daca non-gol
    if(descriere) html += `<p class="descriere">${descriere}</p>`;
    if(dificultate) html += `<span class="badge-dificultate">${dificultate}</span>`;

    // Tipurile campurilor pot veni cu '[]' sau fara - depinde de cum a parsat PHP. Normalizam la array.
    const tipuri = data['numar_campuri[]'] || data.numar_campuri || [];     // Cheile posibile
    const tipuriArr = Array.isArray(tipuri) ? tipuri : [tipuri];            // Daca e scalar (un singur element), il wrappuim in array

    // Indici separati per tip (la fel ca PHP-ul din saveCampuri): paragraf[0], paragraf[1], etc.
    let p_idx = 0, s_idx = 0, img_idx = 0, col_idx = 0;

    tipuriArr.forEach(tip => {                                              // Iteram fiecare camp in ORDINEA in care a fost adaugat
        if(tip == 1) {                                                      // PARAGRAF
            const paragrafe = Array.isArray(data['paragrafe[]']) ? data['paragrafe[]'] :   // Triplul fallback: cheie cu [], cheie fara, sau scalar
                Array.isArray(data.paragrafe) ? data.paragrafe :
                [data['paragrafe[]'] || data.paragrafe || ''];
            const text = encodeHTML(paragrafe[p_idx] || '');                                // XSS escape
            html += text ? `<p>${text.replace(/\n/g, '<br>')}</p>` : `<p>Paragraf</p>`;     // \n -> <br> (textarea-ul nu randeaza newlines)
            p_idx++;

        } else if(tip == 2) {                                                                       // IMAGINE
            // img_preview_X = blob: local (upload nou) || imagine_existenta_X = cale BD (editare fara upload nou)
            const url = data['img_preview_' + img_idx] || imagePathForPreview(data['imagine_existenta_' + img_idx]);
            html += isSafeImageUrl(url)                                                             // Whitelist contra URL-urilor maliticioase
                ? `<img src="${encodeHTML(url)}" class="imagine-mijloc">`                           // OK -> randa imaginea
                : `<div class="imagine-placeholder">Imagine</div>`;                                 // Nu OK / lipseste -> placeholder
            img_idx++;

        } else if(tip == 3) {                                                                       // SFAT PRACTIC
            const sfaturi = Array.isArray(data['sfaturi[]']) ? data['sfaturi[]'] :                  // Acelasi triplu fallback ca la paragrafe
                Array.isArray(data.sfaturi) ? data.sfaturi :
                [data['sfaturi[]'] || data.sfaturi || ''];
            const text = encodeHTML(sfaturi[s_idx] || '');
            html += `
            <div class="sfat-practic">
                <p class="sfat-titlu">Sfat practic</p>
                <p>${text}</p>
            </div>`;
            s_idx++;

        } else if(tip == 4) {                                                                       // SECTIUNE 2 COLOANE
            // Citim tipurile fiecarei coloane (text/imagine) - tot dublul fallback cheie [] / fara
            const rawTipStanga = data['col_stanga_tip[]'] || data['col_stanga_tip'];
            const rawTipDreapta = data['col_dreapta_tip[]'] || data['col_dreapta_tip'];
            const tipStanga = (Array.isArray(rawTipStanga) ? rawTipStanga[col_idx] : rawTipStanga) || 'text';   // Default text daca lipseste
            const tipDreapta = (Array.isArray(rawTipDreapta) ? rawTipDreapta[col_idx] : rawTipDreapta) || 'text';

            // Textele celor 2 coloane (daca tip=text)
            const rawTextStanga = data['col_stanga_text[]'] || data['col_stanga_text'];
            const rawTextDreapta = data['col_dreapta_text[]'] || data['col_dreapta_text'];
            const textStanga = encodeHTML((Array.isArray(rawTextStanga) ? rawTextStanga[col_idx] : rawTextStanga) || '');
            const textDreapta = encodeHTML((Array.isArray(rawTextDreapta) ? rawTextDreapta[col_idx] : rawTextDreapta) || '');

            // Imaginile celor 2 coloane (daca tip=imagine): blob nou sau cale existenta din BD
            const imgStangaExistenta = getIndexedValue(data.col_stanga_imagine_existenta, col_idx);  // Helper pt array sau object
            const imgDreaptaExistenta = getIndexedValue(data.col_dreapta_imagine_existenta, col_idx);
            const imgStanga = data['col_stanga_imagine_preview_' + col_idx] || imagePathForPreview(imgStangaExistenta);
            const imgDreapta = data['col_dreapta_imagine_preview_' + col_idx] || imagePathForPreview(imgDreaptaExistenta);

            // Coloana stanga: text -> <p>, altfel -> <img> (sau placeholder daca URL nu trece whitelist)
            const colStanga = tipStanga === 'text'
                ? `<p>${textStanga || '<span class="text-placeholder">Text stânga...</span>'}</p>`  // Placeholder cand text gol
                : ( isSafeImageUrl(imgStanga)
                    ? `<img src="${imgStanga}" class="imagine-lateral">`
                    : `<div class="imagine-placeholder">Imagine stânga</div>`
                );

            // Coloana dreapta: la fel ca stanga (mirror)
            const colDreapta = tipDreapta === 'text'
                ? `<p>${textDreapta || '<span class="text-placeholder">Text dreapta...</span>'}</p>`
                : ( isSafeImageUrl(imgDreapta)
                    ? `<img src="${imgDreapta}" class="imagine-lateral">`
                    : `<div class="imagine-placeholder">Imagine dreapta</div>`
                );

            html += `
            <div class="sectiune-2col-preview">
                <div class="coloana-preview">${colStanga}</div>
                <div class="coloana-preview">${colDreapta}</div>
            </div>`;
            col_idx++;
        }
    });

    if(data.moment_propice) {                                               // Field optional la finalul lectiei
        html += `
        <div class="moment-propice">
            <p class="moment-titlu">Momentul propice</p>
            <p>${encodeHTML(data.moment_propice)}</p>
        </div>`;
    }

    container.innerHTML = html || '<p class="preview-placeholder">Începe să scrii pentru a vedea preview-ul...</p>'; // Mesaj default daca preview e gol
}


// =====================================================================
// === 5. CONSTRUCTORI FIELD-URI DINAMICE ==============================
// =====================================================================

// Bind handlere pe field-urile DIN INTERIORUL unui field nou adaugat dinamic (paragraf/imagine/sfat/2col)
function adaugaListener(div) {                                              // div = wrapper-ul field-ului nou
    div.querySelectorAll('textarea').forEach(el => {                        // Pe fiecare textarea din el...
        el.addEventListener('input', actualizeazaPreview);                  // ...re-randam la fiecare caracter
    });

    div.querySelectorAll('select').forEach(el => {                          // Select-urile (tip coloana in 2col)
        el.addEventListener('change', actualizeazaPreview);                 // Re-randam la schimbare
    });

    div.querySelectorAll('input[type="file"]').forEach(el => {              // File inputs - acelasi pattern ca la banner
        el.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                if (this.dataset.previewUrl) URL.revokeObjectURL(this.dataset.previewUrl); // Eliberam blob-ul vechi
                this.dataset.previewUrl = URL.createObjectURL(this.files[0]);              // Cream blob nou
                const wrapper = this.closest('.image_field');                              // Cautam wrapper-ul .image_field
                const p = wrapper && wrapper.querySelector('p');                           // <p> cu "Imagine salvata: ..." (daca exista, din editare)
                if(p) p.style.display = 'none';                                            // Il ascundem - userul inlocuieste imaginea
            }
            actualizeazaPreview();
        });
    });
}

// Tip 1 = paragraf
function adaugaParagraf() {
    const container = document.getElementById('fields-container');          // Containerul comun pt toate field-urile dinamice

    const div = document.createElement('div');                              // Wrapper nou
    div.className = 'field';                                                // CSS class comuna

    div.innerHTML = `
        <label>Paragraf<br>
        <div class="paragrafe">
        <textarea name="paragrafe[]"></textarea>
        </label>
        <input type="hidden" name="numar_campuri[]" value="1">
        <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Paragraf</button>
        </div>
    `;
    // ^ name="paragrafe[]"     -> PHP grupeaza in array $_POST['paragrafe']
    // ^ numar_campuri[]=1      -> spune server-ului ce tip e (1=paragraf)
    // ^ onclick="stergeCamp"   -> handler de stergere (definit mai jos)

    container.appendChild(div);                                             // Inseram in DOM
    adaugaListener(div);                                                    // Bind preview update pe noul textarea
    actualizeazaPreview()                                                   // Trigger preview imediat (apare "Paragraf" gol)
}

// Tip 2 = imagine
function adaugaImagine() {
    const container = document.getElementById('fields-container');

    const div = document.createElement('div');
    div.className = 'field';

    div.innerHTML = `
        <label>Imagine</label>
        <div class="image_field">
            <input type="file" name="imageField[]" accept="image/*">
        </div>
        <input type="hidden" name="numar_campuri[]" value="2">
        <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Imagine</button>
    `;
    // ^ name="imageField[]"   -> PHP grupeaza in $_FILES['imageField'] (array de fisiere)
    // ^ accept="image/*"      -> filter in dialogul de fisier (browser side)
    // ^ numar_campuri[]=2     -> tip 2 = imagine

    container.appendChild(div);
    adaugaListener(div);                                                    // Bind change pe file input (creeaza blob, ascunde <p>, re-randa)
    actualizeazaPreview();
}

// Tip 3 = sfat practic
function adaugaSfat() {
    const container = document.getElementById('fields-container');

    const div = document.createElement('div');

    div.className = 'field';

    div.innerHTML = `
        <label>Sfat<br>
        <div class="tips_field">
        <textarea name="sfaturi[]"></textarea>
        </label>
        <input type="hidden" name="numar_campuri[]" value="3">
        <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Sfat</button>
        </div>
    `;
    // ^ name="sfaturi[]"      -> $_POST['sfaturi'] = array de string-uri
    // ^ numar_campuri[]=3     -> tip 3 = sfat practic

    container.appendChild(div);

    adaugaListener(div);
    actualizeazaPreview()
}

// Tip 4 = sectiune cu 2 coloane (fiecare coloana poate fi text sau imagine, comutate prin schimbaTip)
function adaugaSectiune2Col() {
    const container = document.getElementById('fields-container');

    const div = document.createElement('div');
    div.className = 'field sectiune-2col';                                  // Clasa speciala '.sectiune-2col' folosita la preview

    div.innerHTML = `
        <label>Secțiune 2 coloane</label>
        <div class="doua-coloane">
            <div class="coloana">
                <select class="tip-coloana" onchange="schimbaTip(this)">
                    <option value="text">Text</option>
                    <option value="imagine">Imagine</option>
                </select>
                <textarea name="col_stanga_text[]" rows="4" placeholder="Text stânga..."></textarea>
                <input type="file" name="col_stanga_imagine[]" accept="image/*" style="display:none;">
                <input type="hidden" name="col_stanga_tip[]" value="text">
            </div>
            <div class="coloana">
                <select class="tip-coloana" onchange="schimbaTip(this)">
                    <option value="text">Text</option>
                    <option value="imagine">Imagine</option>
                </select>
                <textarea name="col_dreapta_text[]" rows="4" placeholder="Text dreapta..."></textarea>
                <input type="file" name="col_dreapta_imagine[]" accept="image/*" style="display:none;">
                <input type="hidden" name="col_dreapta_tip[]" value="text">
            </div>
        </div>
        <input type="hidden" name="numar_campuri[]" value="4">
        <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Secțiune cu 2 coloane</button>
    `;
    // ^ select.tip-coloana             -> user-ul alege intre text si imagine
    // ^ schimbaTip(this)               -> arata/ascunde textarea vs file
    // ^ textarea / file = vizibilitate -> textarea vizibil, file ascuns initial (default tip=text)
    // ^ col_stanga_tip[]               -> hidden cu valoarea curenta (text/imagine), trimis la server

    container.appendChild(div);
    adaugaListener(div);                                                    // Bind handlere pe textarea, select, file
    actualizeazaPreview();
}

// Comuta intre input text si input file in coloana 2col. Hidden _tip[] e ce vede server-ul - textarea/file se ascund vizual
function schimbaTip(select) {                                                       // select = elementul <select> apasat
    const coloana = select.parentElement;                                           // Cautam coloana parinte (div.coloana)
    const tip = select.value;                                                       // Noua valoare ("text" sau "imagine")
    const hiddenTip = coloana.querySelector('input[type="hidden"][name$="_tip[]"]');// Hidden-ul col_stanga_tip[] / col_dreapta_tip[]
    const textarea = coloana.querySelector('textarea');                             // Textarea-ul cu text
    const fileInput = coloana.querySelector('input[type="file"]');                  // File input-ul cu imagine

    if (tip === 'text') {                       // Vrem text
        textarea.style.display = '';            // Aratam textarea (reset la default)
        fileInput.style.display = 'none';       // Ascundem file
    } else {                                    // Vrem imagine
        textarea.style.display = 'none';        // Ascundem textarea
        fileInput.style.display = '';           // Aratam file
    }

    hiddenTip.value = tip;                      // Salvam noua valoare in hidden (ce vede server-ul)
    actualizeazaPreview();                      // Re-randam preview-ul
}

// Sterge field-ul parinte al butonului - re-randam preview-ul ca sa reflecte
function stergeCamp(btn) {                                                  // btn = butonul apasat ("- Paragraf"/"- Imagine"/...)
    btn.closest('.field').remove();                                         // Cautam in sus parintele .field si il scoatem din DOM
    actualizeazaPreview()                                                   // Re-randam preview-ul (field-ul nu mai apare)
}


// =====================================================================
// === 6. EDITARE - RECONSTRUIRE FIELD-URI LA LOAD =====================
// =====================================================================

// Ataseaza "Imagine salvata: ..." + hidden in coloana din sectiunea 2col
// Hidden-ul e indexat ca array (col_stanga_imagine_existenta[N]) - PHP-ul citeste array
function adaugaImagineExistentaColoana(coloana, hiddenBaseName, index, cale) {
    const fileInput = coloana.querySelector('input[type="file"]');              // Reper pt insertAdjacentElement
    const text = document.createElement('p');                                   // <p> cu mesajul
    text.textContent = 'Imagine salvată: ' + cale;
    fileInput.insertAdjacentElement('afterend', text);                          // Il punem IMEDIAT dupa file input

    const hidden = document.createElement('input');                             // Hidden cu calea existenta
    hidden.type = 'hidden';
    hidden.name = `${hiddenBaseName}[${index}]`;                                // Nume cu [index] - PHP grupeaza in array
    hidden.value = cale;
    fileInput.insertAdjacentElement('afterend', hidden);                        // Tot dupa file input
}

// La editare: reconstruieste field-urile in ordinea din BD si le pre-populeaza cu valorile existente
function reloadData(campuri) {
    document.getElementById('fields-container').innerHTML = '';                 // Curatam containerul (sterge paragraful default daca a fost adaugat)

    campuri.forEach(camp => {                                                   // Iteram in ordinea din BD
        if(camp.tip == 1) {                                                     // PARAGRAF
            adaugaParagraf();                                                   // Cream field-ul gol
            const toate = document.querySelectorAll('textarea[name="paragrafe[]"]'); // Toate paragrafele din DOM
            toate[toate.length - 1].value = camp.valoare || '';                 // Ultimul (cel nou adaugat) primeste valoarea din BD
        } else if(camp.tip == 2) {                                              // IMAGINE
            adaugaImagine();                                                    // Cream field-ul gol
            if(camp.imagine_existenta) {                                        // Daca lectia avea deja o imagine salvata
                const imaginiLectie = document.querySelectorAll('input[name="imageField[]"]');
                const imagineIndex = imaginiLectie.length - 1;                  // Index = ultimul adaugat
                const ultimul = imaginiLectie[imagineIndex].closest('.image_field'); // Wrapper-ul .image_field
                const text = document.createElement('p');                       // Cream <p> cu textul "Imagine salvata: ..."
                text.textContent = 'Imagine salvată: ' + camp.imagine_existenta;
                ultimul.appendChild(text);                                      // Il atasam in wrapper
                const hidden = document.createElement('input');                 // Hidden input cu calea existenta
                hidden.type = 'hidden';
                hidden.name = 'imagine_existenta_' + imagineIndex;              // Indexat (citit de PHP daca user-ul nu uploadeaza alt fisier)
                hidden.value = camp.imagine_existenta;
                ultimul.appendChild(hidden);
            }
        } else if(camp.tip == 3) {                                              // SFAT
            adaugaSfat();
            const toate = document.querySelectorAll('textarea[name="sfaturi[]"]');
            toate[toate.length - 1].value = camp.valoare || '';                 // Acelasi pattern ca la paragraf
        } else if(camp.tip == 4) {                                              // SECTIUNE 2 COLOANE
            adaugaSectiune2Col();                                               // Cream field-ul gol
            const sectiuni = document.querySelectorAll('.sectiune-2col');
            const sectiune = sectiuni[sectiuni.length - 1];                     // Cea adaugata acum (ultima)
            const sectiuneIndex = sectiuni.length - 1;                          // Folosit la indexarea hidden inputs
            const coloane = sectiune.querySelectorAll('.coloana');              // [stanga, dreapta]

            // COLOANA STANGA
            const selectStanga = coloane[0].querySelector('select');            // <select> cu text/imagine
            selectStanga.value = camp.tip_stanga || 'text';                     // Setam valoarea (default text)
            schimbaTip(selectStanga);                                           // Trigger schimbaTip ca sa apara textarea sau file dupa caz
            if(camp.tip_stanga === 'text') {                                    // Coloana e text
                coloane[0].querySelector('textarea').value = camp.text_stanga || ''; // Pre-populam textarea
            } else if(camp.img_stanga) {                                        // Coloana e imagine si exista una salvata
                adaugaImagineExistentaColoana(coloane[0], 'col_stanga_imagine_existenta', sectiuneIndex, camp.img_stanga);
            }

            // COLOANA DREAPTA (mirror de stanga)
            const selectDreapta = coloane[1].querySelector('select');
            selectDreapta.value = camp.tip_dreapta || 'text';
            schimbaTip(selectDreapta);
            if(camp.tip_dreapta === 'text') {
                coloane[1].querySelector('textarea').value = camp.text_dreapta || '';
            } else if(camp.img_dreapta) {
                adaugaImagineExistentaColoana(coloane[1], 'col_dreapta_imagine_existenta', sectiuneIndex, camp.img_dreapta);
            }
        }
    });
    actualizeazaPreview();                                                      // Re-randam preview-ul cu toate datele incarcate
}


// =====================================================================
// === 7. INITIALIZARE - BIND-URI INITIALE (rulate o data, la load) ====
// =====================================================================

// --- 7.1 Tracking buton submit (Publica vs Ciorna) ---
// Pe fiecare buton de submit din form, salvam value-ul cand e click
document.querySelectorAll('#formLectie button[type="submit"]').forEach(btn => {
    btn.addEventListener('click', function() { clickedActiune = this.value; });
});

// --- 7.2 Submit form (AJAX in loc de submit clasic) ---
const formLectie = document.getElementById('formLectie');           // Form-ul principal
if (formLectie) {                                                   // Defensive: doar daca exista in pagina
    formLectie.addEventListener('submit', async function(event) {   // async = folosim await mai jos
        event.preventDefault();                                     // Oprim submit-ul HTML clasic (care refresh-eaza pagina)
        const formData = new FormData(this);                        // FormData = container care suporta si fisiere (multipart)
        formData.append('actiune', clickedActiune);                 // Atasam manual ce buton a fost apasat

        // action-ul form-ului arata: "/create-lesson/42?action=storeData" (edit) sau "/create-lesson?action=storeData" (creare)
        const match = this.getAttribute('action').match(/create-lesson\/(\d+)/); // Cautam id-ul (cifrele dupa /)
        const lessonId = match ? match[1] : null;                                // null = lectie noua
        // Construim URL: /api/create-lesson/save  SAU  /api/create-lesson/save/42
        const saveUrl = apiPath + lessonApiPath + '/save' + (lessonId ? '/' + lessonId : '');

        try {                                                                                   // Prindem erorile de retea
            const response = await globalApiFetch(saveUrl, { method: 'POST', body: formData }); // globalApiFetch = wrapper peste fetch (in global.js)
            const text = await response.text();                                                 // Citim ca text intai (nu .json()) ca sa putem logga raw-ul in caz de eroare
            let json;
            try {
                json = JSON.parse(text);                                            // Incercam sa parsam JSON
            } catch (e) {                                                           // Server-ul a returnat HTML/PHP error in loc de JSON
                console.error('Raspuns invalid de la server:', text);               // Log raw text pt debug
                showEroare('Eroare server. Verificați consola pentru detalii.');    // UI: mesaj generic
                return;                                                             // Iesim, nu mai procesam
            }

            if (json.success) {                                             // Server-ul a salvat cu succes
                if (json.status === 'draft') {                              // Ciorna -> admin panel
                    window.location.href = base_path + '/admin-panel#drafts'; // Hash #drafts ca tab-ul de drafts sa fie activ
                } else {                                                    // Publicata -> direct la lectie
                    window.location.href = base_path + '/lectie/' + json.slug; // slug = titlu cu cratime, vine de la server
                }
            } else {                                                        // success=false -> eroare de validare/permisiune
                showEroare(json.message || 'Eroare la salvare');            // Afisam mesajul de la server, sau fallback
            }
        } catch (err) {                                                     // Eroare de retea / server cazut
            console.error('Eroare submit:', err);
            showEroare('Eroare la trimiterea formularului: ' + err.message);
        }
    });
}

// --- 7.3 Preview-update pe field-urile statice (titlu, descriere, dificultate) ---
// Cele dinamice (paragraf/imagine/sfat/2col adaugate cu butoanele +) se bindeaza in adaugaListener
document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(el => {
    el.addEventListener('input', actualizeazaPreview);          // 'input' = la fiecare caracter tastat
    el.addEventListener('change', actualizeazaPreview);         // 'change' = la pierdere focus / schimbare select
});

// --- 7.4 File input pentru banner - cream blob URL local pt preview (fara upload la server) ---
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {                                   // User-ul a ales un fisier
        if (this.files && this.files[0]) {                                          // Defensive: exista FileList + primul fisier
            if (this.dataset.previewUrl) URL.revokeObjectURL(this.dataset.previewUrl); // Eliberam blob-ul vechi (memory leak la reupload)
            this.dataset.previewUrl = URL.createObjectURL(this.files[0]);           // Cream blob: URL nou (memorie locala, fara upload)
        }
        actualizeazaPreview();                                                      // Re-randam preview-ul
    });
});

// --- 7.5 La load: decide intre editare (reconstruieste) si creare noua (paragraf default) ---
// campuriSalvate vine injectat din template (PHP face json_encode si pune intr-un <script>)
window.addEventListener('load', function() {                                // Asteptam ca tot DOM-ul + resursele sa fie incarcate
    if (campuriSalvate && campuriSalvate.length > 0) {                      // Editare: avem campuri existente
        reloadData(campuriSalvate);                                         // Le reconstruim in form
    } else {                                                                // Creare noua: form gol
        adaugaParagraf();                                                   // Adaugam un paragraf default ca punct de plecare
    }
});
