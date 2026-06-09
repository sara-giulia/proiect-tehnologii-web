const base_path = window.APP_BASE_PATH;
const apiPath = base_path + "/api";
const lessonApiPath = "/create-lesson";

// Trackeaza ce buton de submit a fost apasat (Publica vs Ciorna) -> trimitem ca 'actiune' la server
let clickedActiune = 'draft';
document.querySelectorAll('#formLectie button[type="submit"]').forEach(btn => {
    btn.addEventListener('click', function() { clickedActiune = this.value; });
});

const formLectie = document.getElementById('formLectie');
if (formLectie) {
    formLectie.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        formData.append('actiune', clickedActiune);

        const match = this.getAttribute('action').match(/create-lesson\/(\d+)/);
        const lessonId = match ? match[1] : null;
        const saveUrl = apiPath + lessonApiPath + '/save' + (lessonId ? '/' + lessonId : '');

        try {
            const response = await globalApiFetch(saveUrl, { method: 'POST', body: formData });
            const text = await response.text();
            let json;
            try {
                json = JSON.parse(text);
            } catch (e) {
                console.error('Raspuns invalid de la server:', text);
                showEroare('Eroare server. Verificați consola pentru detalii.');
                return;
            }

            if (json.success) {
                if (json.status === 'draft') {
                    window.location.href = base_path + '/admin-panel#drafts';
                } else {
                    window.location.href = base_path + '/lectie/' + json.slug;
                }
            } else {
                showEroare(json.message || 'Eroare la salvare');
            }
        } catch (err) {
            console.error('Eroare submit:', err);
            showEroare('Eroare la trimiterea formularului: ' + err.message);
        }
    });
}

function showEroare(msg) {
    const eroareEl = document.querySelector('.formular > span');
    if (eroareEl) {
        eroareEl.textContent = msg;
        eroareEl.style.display = 'inline';
        eroareEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(el => {
        el.addEventListener('input', actualizeazaPreview);
        el.addEventListener('change', actualizeazaPreview);
    });

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                // Eliberam blob-ul vechi inainte de a crea unul nou (altfel memory leak la reupload)
                if (this.dataset.previewUrl) URL.revokeObjectURL(this.dataset.previewUrl);
                this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
            }
            actualizeazaPreview();
        });
    });

    // Debounce: la tastare rapida (mai multe input-uri pe secunda) facem UN singur POST dupa ce userul se opreste
    let previewTimer = null;
    function actualizeazaPreview() {
        clearTimeout(previewTimer);
        previewTimer = setTimeout(actualizeazaPreviewNow, 250);
    }

    // Strange tot form-ul si trimite la /preview ca server-ul sa-l valideze + sa ne intoarca exact ce avem
    function actualizeazaPreviewNow() {
        const date = new FormData();
        document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(input => {
            date.append(input.name, input.value);
        });
        document.querySelectorAll('#formLectie input[type="hidden"]').forEach(input => {
            date.append(input.name, input.value);
        });

        // URL-urile blob: din file inputs nu pot fi trimise prin POST -> le pasam ca string cu cheie speciala
        let imgIdx = 0;
        document.querySelectorAll('#formLectie input[name="imageField[]"]').forEach((input) => {
            if (input.dataset.previewUrl) {
                date.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
            imgIdx++;
        });

        let colIdx = 0;
        document.querySelectorAll('.sectiune-2col').forEach(sectiune => {
            sectiune.querySelectorAll('.coloana').forEach((coloana, i) => {
                const parte = i === 0 ? 'stanga' : 'dreapta';
                const fileInput = coloana.querySelector('input[type="file"]');
                if (fileInput && fileInput.dataset.previewUrl) {
                    date.append('col_' + parte + '_imagine_preview_' + colIdx, fileInput.dataset.previewUrl);
                }
            });
            colIdx++;
        });

        globalApiFetch(apiPath + lessonApiPath + '/preview', {
            method: 'POST',
            body: date
        })
        .then(r => r.json())
        .then(data => renderPreview(data));
    }

    function adaugaListener(div) {
        div.querySelectorAll('textarea').forEach(el => {
            el.addEventListener('input', actualizeazaPreview);
        });

        div.querySelectorAll('select').forEach(el => {
            el.addEventListener('change', actualizeazaPreview);
        });

        div.querySelectorAll('input[type="file"]').forEach(el => {
            el.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    // Eliberam blob-ul vechi inainte de a crea unul nou (altfel memory leak la reupload)
                    if (this.dataset.previewUrl) URL.revokeObjectURL(this.dataset.previewUrl);
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                    const wrapper = this.closest('.image_field');
                    const p = wrapper && wrapper.querySelector('p');
                    if(p) p.style.display = 'none';
                }
                actualizeazaPreview();
            });
        });
    }

    function adaugaParagraf() {
        const container = document.getElementById('fields-container');

        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Paragraf</label>
            <div class="paragrafe">
                <textarea name="paragrafe[]"></textarea>
                <input type="hidden" name="numar_campuri[]" value="1">
                <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Paragraf</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }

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

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function adaugaSfat() {
        const container = document.getElementById('fields-container');

        const div = document.createElement('div');

        div.className = 'field';

        div.innerHTML = `
            <label>Sfat</label>
            <div class="tips_field">
                <textarea name="sfaturi[]"></textarea>
                <input type="hidden" name="numar_campuri[]" value="3">
                <button type="button" class="btn-delete" onclick="stergeCamp(this)">- Sfat</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }


    function stergeCamp(btn) {
        btn.closest('.field').remove();
        actualizeazaPreview()
    }

    // campuriSalvate vine injectat din template (PHP -> JSON in <script>). La editare contine campurile lectiei; gol la creare noua.
    window.addEventListener('load', function() {
        if (campuriSalvate && campuriSalvate.length > 0) {
            reloadData(campuriSalvate);
        } else {
            adaugaParagraf();
        }
    });

    function adaugaSectiune2Col() {
        const container = document.getElementById('fields-container');

        const div = document.createElement('div');
        div.className = 'field sectiune-2col';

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

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function schimbaTip(select) {
        const coloana = select.parentElement;
        const tip = select.value;
        const hiddenTip = coloana.querySelector('input[type="hidden"][name$="_tip[]"]');
        const textarea = coloana.querySelector('textarea');
        const fileInput = coloana.querySelector('input[type="file"]');

        if (tip === 'text') {
            textarea.style.display = '';
            fileInput.style.display = 'none';
        } else {
            textarea.style.display = 'none';
            fileInput.style.display = '';
        }

        hiddenTip.value = tip;
        actualizeazaPreview();
    }

    function renderPreview(data) {
        const container = document.getElementById('preview-continut');
        let html = '';

        const titlu = encodeHTML(data.title || '');
        const descriere = encodeHTML(data.descriere || '');
        const dificultate = encodeHTML(data.difficulty || '');

        if(titlu) html += `<h1>${titlu}</h1>`;
        if(descriere) html += `<p class="descriere">${descriere}</p>`;
        if(dificultate) html += `<span class="badge-dificultate">${dificultate}</span>`;

        const tipuri = data['numar_campuri[]'] || data.numar_campuri || [];
        const tipuriArr = Array.isArray(tipuri) ? tipuri : [tipuri];

        let p_idx = 0, s_idx = 0, img_idx = 0, col_idx = 0;

        tipuriArr.forEach(tip => {
            if(tip == 1) {
                const paragrafe = Array.isArray(data['paragrafe[]']) ? data['paragrafe[]'] :
                    Array.isArray(data.paragrafe) ? data.paragrafe :
                    [data['paragrafe[]'] || data.paragrafe || ''];
                const text = encodeHTML(paragrafe[p_idx] || '');
                html += text ? `<p>${text.replace(/\n/g, '<br>')}</p>` : `<p>Paragraf</p>`;
                p_idx++;

            } else if(tip == 2) {
                const url = data['img_preview_' + img_idx] || imagePathForPreview(data['imagine_existenta_' + img_idx]);
                html += isSafeImageUrl(url)
                    ? `<img src="${encodeHTML(url)}" class="imagine-mijloc" alt="Imagine lectie">`
                    : `<div class="imagine-placeholder">Imagine</div>`;
                img_idx++;

            } else if(tip == 3) {
                const sfaturi = Array.isArray(data['sfaturi[]']) ? data['sfaturi[]'] :
                    Array.isArray(data.sfaturi) ? data.sfaturi :
                    [data['sfaturi[]'] || data.sfaturi || ''];
                const text = encodeHTML(sfaturi[s_idx] || '');
                html += `
                <div class="sfat-practic">
                    <p class="sfat-titlu">Sfat practic</p>
                    <p>${text}</p>
                </div>`;
                s_idx++;

            } else if(tip == 4) {
                const rawTipStanga = data['col_stanga_tip[]'] || data['col_stanga_tip'];
                const rawTipDreapta = data['col_dreapta_tip[]'] || data['col_dreapta_tip'];
                const tipStanga = (Array.isArray(rawTipStanga) ? rawTipStanga[col_idx] : rawTipStanga) || 'text';
                const tipDreapta = (Array.isArray(rawTipDreapta) ? rawTipDreapta[col_idx] : rawTipDreapta) || 'text';

                const rawTextStanga = data['col_stanga_text[]'] || data['col_stanga_text'];
                const rawTextDreapta = data['col_dreapta_text[]'] || data['col_dreapta_text'];
                const textStanga = encodeHTML((Array.isArray(rawTextStanga) ? rawTextStanga[col_idx] : rawTextStanga) || '');
                const textDreapta = encodeHTML((Array.isArray(rawTextDreapta) ? rawTextDreapta[col_idx] : rawTextDreapta) || '');

                const imgStangaExistenta = getIndexedValue(data.col_stanga_imagine_existenta, col_idx);
                const imgDreaptaExistenta = getIndexedValue(data.col_dreapta_imagine_existenta, col_idx);
                const imgStanga = data['col_stanga_imagine_preview_' + col_idx] || imagePathForPreview(imgStangaExistenta);
                const imgDreapta = data['col_dreapta_imagine_preview_' + col_idx] || imagePathForPreview(imgDreaptaExistenta);

                const colStanga = tipStanga === 'text'
                    ? `<p>${textStanga || '<span class="text-placeholder">Text stânga...</span>'}</p>`
                    : ( isSafeImageUrl(imgStanga) 
                        ? `<img src="${encodeHTML(imgStanga)}" class="imagine-lateral" alt="Imagine coloana stanga">` 
                        : `<div class="imagine-placeholder">Imagine stânga</div>`
                    );

                const colDreapta = tipDreapta === 'text'
                    ? `<p>${textDreapta || '<span class="text-placeholder">Text dreapta...</span>'}</p>`
                    : ( isSafeImageUrl(imgDreapta) 
                        ? `<img src="${encodeHTML(imgDreapta)}" class="imagine-lateral" alt="Imagine coloana dreapta">` 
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

        if(data.moment_propice) {
            html += `
            <div class="moment-propice">
                <p class="moment-titlu">Momentul propice</p>
                <p>${encodeHTML(data.moment_propice)}</p>
            </div>`;
        }

        container.innerHTML = html || '<p class="preview-placeholder">Începe să scrii pentru a vedea preview-ul...</p>';
    }

    function getIndexedValue(value, index) {
        if(!value) return '';

        if(Array.isArray(value)) {
            return value[index] || '';
        }

        if(typeof value === 'object') {
            return value[String(index)] || '';
        }

        return '';
    }

    // blob: = upload local (in-memory), /... = path absolut deja, altfel prefixam cu base_path
    function imagePathForPreview(path) {
        if(!path) return '';

        if(path.startsWith('blob:') || path.startsWith('/')) {
            return path;
        }

        return `${base_path}/${path}`;
    }

    // Whitelist contra URL-urilor arbitrare (data:, javascript:, http://evil...) injectate prin form
    function isSafeImageUrl(url) {
        if (!url) return false;

        return url.startsWith('blob:')
            || url.startsWith('/')
            || url.startsWith('images/');
    }

    function reloadData(campuri) {
    document.getElementById('fields-container').innerHTML = '';
    
    campuri.forEach(camp => {
        if(camp.tip == 1) {
            adaugaParagraf();
            const toate = document.querySelectorAll('textarea[name="paragrafe[]"]');
            toate[toate.length - 1].value = camp.valoare || '';
        } else if(camp.tip == 2) {
            adaugaImagine();
            if(camp.imagine_existenta) {
                const imaginiLectie = document.querySelectorAll('input[name="imageField[]"]');
                const imagineIndex = imaginiLectie.length - 1;
                const ultimul = imaginiLectie[imagineIndex].closest('.image_field');
                const text = document.createElement('p');
                text.textContent = 'Imagine salvată: ' + camp.imagine_existenta;
                ultimul.appendChild(text);
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'imagine_existenta_' + imagineIndex;
                hidden.value = camp.imagine_existenta;
                ultimul.appendChild(hidden);
            }
        } else if(camp.tip == 3) {
            adaugaSfat();
            const toate = document.querySelectorAll('textarea[name="sfaturi[]"]');
            toate[toate.length - 1].value = camp.valoare || '';
        } else if(camp.tip == 4) {
            adaugaSectiune2Col();
            const sectiuni = document.querySelectorAll('.sectiune-2col');
            const sectiune = sectiuni[sectiuni.length - 1];
            const sectiuneIndex = sectiuni.length - 1;
            const coloane = sectiune.querySelectorAll('.coloana');
            
            const selectStanga = coloane[0].querySelector('select');
            selectStanga.value = camp.tip_stanga || 'text';
            schimbaTip(selectStanga);
            if(camp.tip_stanga === 'text') {
                coloane[0].querySelector('textarea').value = camp.text_stanga || '';
            } else if(camp.img_stanga) {
                adaugaImagineExistentaColoana(coloane[0], 'col_stanga_imagine_existenta', sectiuneIndex, camp.img_stanga);
            }
            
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
    actualizeazaPreview();
}

function adaugaImagineExistentaColoana(coloana, hiddenBaseName, index, cale) {
    const fileInput = coloana.querySelector('input[type="file"]');
    const text = document.createElement('p');
    text.textContent = 'Imagine salvată: ' + cale;
    fileInput.insertAdjacentElement('afterend', text);

    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = `${hiddenBaseName}[${index}]`;
    hidden.value = cale;
    fileInput.insertAdjacentElement('afterend', hidden);
}
