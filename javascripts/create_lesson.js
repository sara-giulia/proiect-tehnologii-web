document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(el => {
        el.addEventListener('input', actualizeazaPreview);
        el.addEventListener('change', actualizeazaPreview);
    });

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
            }
            actualizeazaPreview();
        });
    });

    function actualizeazaPreview() {
        const date = new FormData();
        document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(input => {
            date.append(input.name, input.value);
        });

        document.querySelectorAll('#formLectie input[type="hidden"]').forEach(input => {
            date.append(input.name, input.value);
        });
    
        let imgIdx = 0;
        document.querySelectorAll('#formLectie input[type="file"]').forEach((input) => {
            if (input.dataset.previewUrl) {
                date.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
        imgIdx++; 
        });

        document.querySelectorAll('input[name^="imagine_existenta_"]').forEach(input => {
            date.append(input.name, input.value);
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
    
        fetch('/Proiect-Tehnologii-Web/preview_lectie.php', {
            method: 'POST',
            body: date
        })
        .then(r => r.text())
        .then(html => {
            document.getElementById('preview-continut').innerHTML = html;
        });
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
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                    const p = this.closest('.image_field').querySelector('p');
                    if(p) p.style.display = 'none';
                }
                actualizeazaPreview();
            });
        });
    }

    function adaugaParagraf() {
        const container = document.getElementById('fields-container');

        const index = document.querySelectorAll('textarea[name="paragrafe[]"]').length + 1;

        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Paragraf ${index}<br>
            <div class="paragrafe">
            <textarea name="paragrafe[]"></textarea>
            </label>
            <input type="hidden" name="numar_campuri[]" value="1">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }

    function adaugaImagine() {
        const container = document.getElementById('fields-container');
        const index = document.querySelectorAll('input[name="imageField[]"]').length + 1;

        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Imagine ${index}</label>
            <div class="image_field">
                <input type="file" name="imageField[]" accept="image/*">
            </div>
            <input type="hidden" name="numar_campuri[]" value="2">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
        `;

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function adaugaSfat() {
        const container = document.getElementById('fields-container');
    
        const index = document.querySelectorAll('textarea[name="sfaturi[]"]').length + 1;

        const div = document.createElement('div');

        div.className = 'field';

        div.innerHTML = `
            <label>Sfat ${index}<br>
            <div class="tips_field">
            <textarea name="sfaturi[]"></textarea>
            </label>
            <input type="hidden" name="numar_campuri[]" value="3">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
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

    window.onload = function() {
        if (campuriSalvate.length > 0) {
            campuriSalvate.forEach(camp => {
                if (camp.tip == 1) {
                    adaugaParagraf();
                    const toate = document.querySelectorAll('textarea[name="paragrafe[]"]');
                    toate[toate.length - 1].value = camp.valoare;
                } else if (camp.tip == 2) {
                    adaugaImagine();
                    if (camp.imagine_existenta) {
                        const campuri = document.querySelectorAll('.image_field');
                        const ultimul = campuri[campuri.length - 1];
                        
                        const text = document.createElement('p');
                        text.textContent = 'Imagine salvată: ' + camp.imagine_existenta;
                        ultimul.appendChild(text);
                        
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'imagine_existenta_' + (document.querySelectorAll('.image_field').length - 1);
                        hidden.value = camp.imagine_existenta;
                        ultimul.appendChild(hidden);
                    }
                } else if (camp.tip == 3) {
                    adaugaSfat();
                    const toate = document.querySelectorAll('textarea[name="sfaturi[]"]');
                    toate[toate.length - 1].value = camp.valoare;
                } else if (camp.tip == 4) {
                    adaugaSectiune2Col();
                    const sectiuni = document.querySelectorAll('.sectiune-2col');
                    const sectiune = sectiuni[sectiuni.length - 1];
                    const coloane = sectiune.querySelectorAll('.coloana');
                    
                    const selectStanga = coloane[0].querySelector('select');
                    selectStanga.value = camp.tip_stanga;
                    schimbaTip(selectStanga);
                    if (camp.tip_stanga === 'text') {
                        coloane[0].querySelector('textarea').value = camp.text_stanga;
                    }
                    
                    const selectDreapta = coloane[1].querySelector('select');
                    selectDreapta.value = camp.tip_dreapta;
                    schimbaTip(selectDreapta);
                    if (camp.tip_dreapta === 'text') {
                        coloane[1].querySelector('textarea').value = camp.text_dreapta;
                    }
                }
            });
            actualizeazaPreview(); 
        } else {
            adaugaParagraf();
        }
    };

    function adaugaSectiune2Col() {
        const container = document.getElementById('fields-container');
        const index = document.querySelectorAll('.sectiune-2col').length + 1;

        const div = document.createElement('div');
        div.className = 'field sectiune-2col';

        div.innerHTML = `
            <label>Secțiune 2 coloane ${index}</label>
            <div class="doua-coloane">
                <div class="coloana">
                    <select class="tip-coloana" onchange="schimbaTip(this)">
                        <option value="text">Text</option>
                        <option value="imagine">Imagine</option>
                    </select>
                    <textarea name="col_stanga_text[]" rows="4" placeholder="Text stânga..."></textarea>
                    <input type="hidden" name="col_stanga_tip[]" value="text">
                </div>
                <div class="coloana">
                    <select class="tip-coloana" onchange="schimbaTip(this)">
                        <option value="text">Text</option>
                        <option value="imagine">Imagine</option>
                    </select>
                    <textarea name="col_dreapta_text[]" rows="4" placeholder="Text dreapta..."></textarea>
                    <input type="hidden" name="col_dreapta_tip[]" value="text">
                </div>
            </div>
            <input type="hidden" name="numar_campuri[]" value="4">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
        `;

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function schimbaTip(select) {
        const coloana = select.parentElement;
        const tip = select.value;
        const hiddenTip = coloana.querySelector('input[type="hidden"]');
        
        coloana.querySelectorAll('textarea, input[type="file"]').forEach(el => el.remove());
        
        if (tip === 'text') {
            const textarea = document.createElement('textarea');
            textarea.rows = 4;
            textarea.placeholder = 'Text...';
            const name = hiddenTip.name.replace('tip', 'text');
            textarea.name = name;
            coloana.appendChild(textarea);
            textarea.addEventListener('input', actualizeazaPreview);
        } else {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            const name = hiddenTip.name.replace('tip', 'imagine');
            input.name = name;
            coloana.appendChild(input);
            input.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                }
                actualizeazaPreview();
            });
        }
        
        hiddenTip.value = tip;
        actualizeazaPreview();
    }