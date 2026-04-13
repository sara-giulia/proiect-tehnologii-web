        document.querySelectorAll('#formTest input[type="text"], #formTest textarea, #formTest select').forEach(el => {
        el.addEventListener('input', actualizeazaPreview);
        el.addEventListener('change', actualizeazaPreview);
    });

    let prize_exists = false;
    let question_has_image = [];
    let questionIndex = 0;

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
            }
            actualizeazaPreview();
        });
    });

    document.querySelectorAll('#formTest input[type="checkbox"]').forEach(input => {
    if (input.checked) {
        date.append(input.name, input.value);
        }
    });

    function actualizeazaPreview() {
        const date = new FormData();
        document.querySelectorAll('#formTest input[type="text"], #formTest textarea, #formTest select').forEach(input => {
            date.append(input.name, input.value);
        });

        document.querySelectorAll('#formTest input[type="hidden"]').forEach(input => {
            date.append(input.name, input.value);
        });
    
        let imgIdx = 0;
        document.querySelectorAll('#formTest input[type="file"]').forEach((input) => {
            if (input.dataset.previewUrl) {
                date.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
        imgIdx++; 
        });
    
        fetch('/Proiect-Tehnologii-Web/preview_test.php', {
            method: 'POST',
            body: date
        })
        .then(r => r.text())
        .then(html => {
            document.getElementById('preview-continut').innerHTML = html;
        });
    }

    function adaugaPremiu() {
        if(prize_exists){
            return;}

        const container = document.getElementById('fields-container');
        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Premiu
            <div class="prize_field">
                <input type="file" name="premiu" accept="image/*">
            </div>
            </label>
            <button type="button" onclick="stergeCampPremiu(this)">Șterge</button>
            `;

        container.appendChild(div);
        adaugaListener(div);
        prize_exists = true;
        document.getElementById('btnAdaugaPremiu').style.display = 'none';
        
    }

    function adaugaOptiuni(btn, q_index) {
        const container = btn.closest('.field').querySelector('.question-container');
    
        const index = container.querySelectorAll(`textarea[name^="optiuni[${q_index}]"]`).length;

        const div = document.createElement('div');

        div.className = 'field';

        div.innerHTML = `
            <label>Optiunea ${index+1}<br>
            <div class="option_field">
                <textarea name="optiuni[${q_index}][${index}]"></textarea>
                <input type="checkbox" name="valoare_adevar[${q_index}][${index}]" value="1">Raspuns corect?<br>
            </label>
            <input type="hidden" name="numar_campuri[]" value="4">
            <button type="button" onclick="stergeCamp(this)">Șterge optiune</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }

    function adaugaIntrebari() {
        
        const container = document.getElementById('fields-container');
    
        const index = questionIndex++;

        const q_index = document.querySelectorAll(`textarea[name^="intrebari["]`).length;

        const div = document.createElement('div');

        div.className = 'field';

        div.innerHTML = `
            <label>Intrebarea ${q_index+ 1}<br>
            <div class="question_field">
                <textarea name="intrebari[${index}]"></textarea>
                <label>Punctaj
                <input type="number" name="punctaj_intrebare[${index}]" placeholder="Punctaj" min="1" max="100" required>
                <input type="checkbox" name="alegeri[${index}]" id="alegeri_${index}">Intrebarea are alegeri multiple<br>
                <input type="file" name="imagine_asociata[]" style="display:none;">
                </label>
            </label>
            <div class="question-container"></div>
            <input type="hidden" name="numar_campuri[]" value="3">
            <button type="button" onclick="stergeCamp(this)">Șterge Intrebare</button>
            <button type="button" id="btnAdaugaImagine_${index}" onclick="adaugaImagineIntrebare(this, ${index})">Adauga imagine</button>
            <button type="button" id="stergeImagineIntrebare_${index}" onclick="stergeImagineIntrebare(this, ${index})" style="display:none;">Elimina imagine</button>
            <button type="button" onclick="adaugaOptiuni(this, ${index})">Adauga optiuni</button>
            </div>
        `;

        question_has_image.push(false);

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }

    function adaugaImagineIntrebare(btn, q_index){
        if(question_has_image[q_index]){
            return;
        }
        const container = btn.closest('.question_field');
        const input = container.querySelector('input[type="file"]');
        const deleteButton = container.querySelector(`#stergeImagineIntrebare_${q_index}`);
        
        input.style.display = 'block';
        btn.style.display = 'none';
        deleteButton.style.display = 'inline';

        question_has_image[q_index] = true;
        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function stergeCamp(btn) {
        btn.closest('.field').remove();
        actualizeazaPreview()
    }

    function stergeImagineIntrebare(btn, q_index) {
        const container = btn.closest('.question_field');
        const input = container.querySelector('input[type="file"]');
        const addImg = container.querySelector(`#btnAdaugaImagine_${q_index}`);
        input.style.display = 'none';
        addImg.style.display = 'inline';
        btn.style.display = 'none';
        actualizeazaPreview()
        question_has_image[q_index] = false;
        document.getElementById('btnAdaugaImagine_' + q_index).style.display = 'inline-block';
        console.log("Intrebarea" + q_index + " has image=" + question_has_image[q_index]);
    }

    function stergeCampPremiu(btn) {
        btn.closest('.field').remove();
        prize_exists = false;
        document.getElementById('btnAdaugaPremiu').style.display = 'inline-block';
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
                }
                actualizeazaPreview();
            });
        });
    }