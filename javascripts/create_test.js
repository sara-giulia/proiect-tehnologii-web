const base_path = window.location.pathname.split('/').slice(0, 2).join('/'); 
const apiPath = base_path + "/api";

const testApiPath = "/create-test";
const loadDataApi = "/load";
const saveDataApi = "/save";
const previewApi = "/preview";

const RIGHT_ARROW = "→";
const LEFT_ARROW = "←";

let prize_exists = false;
let question_has_image = [];
let questionIndex = 0;
let firstQuestionId;
let questionCount;
let currQuestion = 0;
let testData = null;
let importTestData = null;
    
document.querySelectorAll('#formTest input[type="text"], #formTest input[type="number"], #formTest textarea, #formTest select').forEach(el => {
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



    const form = document.getElementById('formTest');

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const formData = new FormData(form);

        const response = await globalApiFetch(`${apiPath}${testApiPath}${saveDataApi}`, {
            method: 'POST',
            body: formData
        });

        if(!response){
            return;
        }

        responseData = await response.json();


        if (responseData?.success === false) {
            const errorBox = document.getElementById('mesaj_eroare');
            errorBox.style.display = 'block';
            errorBox.innerHTML = '';
            const paragraph = document.createElement('p');
            paragraph.textContent = responseData?.eroare || responseData?.message || 'Datele invalide.';
            errorBox.appendChild(paragraph);
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        window.location.href = responseData.redirect !== null
            ? responseData.redirect
            : base_path + testApiPath;
    
    });

    const fileInputCSV = document.getElementById("importCSV");
        fileInputCSV.addEventListener("change", async function () {
            const file = fileInputCSV.files[0];
            if (file && file.name.endsWith(".csv")) {
                importTestData = await handleCsvFile(file);
                //console.log(importTestData);
                importData(importTestData);
            } else {
                alert("Please select a CSV file.");
            }
        });

    /*
        Fisierele CSV trebuie manevrate mai special, continutul lor nu e la fel de standard de preluat
        ca in cazul fisierelor JSON. Acestea trebuie luate linie cu linie, care la randul lor sunt 
        parsate prin intermediul unei functii intermediare datorita felului in care continutul unui csv 
        este separat

        Header-ul dintr-un csv va fi mereul in prima linie, iar informatia preluata va fi mereu dupa
        aceasta.

        Intrebarile sunt mapate separat, intrucat continutul intrebarilor va fi repetat de mai multe
        din cauza felului in care csv-ul este formatat (toate campurile sunt puse la un loc, si nu exista
        o separare clara ca in cazul fisierelor JSON)
    */

     async function handleCsvFile(file) {
        const content = await file.text();
        const lines = content.trim().split(/\r?\n/);

        const headers = parseCSVLine(lines[0]);

        const rows = lines.slice(1).map(line => {
            const values = parseCSVLine(line);
            const row = {};

            headers.forEach((header, index) => {
                row[header] = values[index] ?? "";
            });

            return row;
        });

        const intrebariMap = {};

        rows.forEach(row => {
            const index = row.intrebare_index;

            /*
                Daca continutul intrebarii nu exista, acesta va fi preluat din continutul randului
                actual, ca mai apoi sa-i fie asociate optiunile. Nu ar trebui sa poti asocia
                optiuni unei intrebari care nu exista.
            */

            if (!intrebariMap[index]) {
                intrebariMap[index] = {
                    textul_intrebarii: String(encodeHTML(row.textul_intrebarii) ?? ""),
                    imagine_asociata: null,
                    alegeri_multiple: Boolean(row.alegeri_multiple === "1" ?? false),
                    punctaj: Number(row.punctaj ?? 0),
                    optiuni: []
                };
            }

            if(intrebariMap[index]){
                intrebariMap[index].optiuni.push({
                    textul_optiunii: String(encodeHTML(row.textul_optiunii) ?? ""),
                    este_corecta: Boolean(row.este_corecta === "1" ?? false)
                });
            }
        });

        const firstRow = rows[0] ?? {};

        return {
            lectie: Number(firstRow.lectie ?? ""),
            timp_limita: Number(firstRow.timp_limita ?? 0),
            punctaj_maxim: Number(firstRow.punctaj_maxim ?? 0),
            punctaj_minim: Number(firstRow.punctaj_minim ?? 0),
            premiu: null,
            intrebari: Object.values(intrebariMap)
        };
    }

    /*
        Prelucreaza liniile din csv individual. Datele dintr-un format csv sunt separate cu virgula intre 
        ele, insa in cadrul aplicatiei, datele trimise pot contine virgula, asadar, trebuie verificat 
        daca virgula dintr-un fragment reprezinta informatie (o gasim intre ghinimele) sau nu
    */

    function parseCSVLine(line) {
        const result = [];
        let current = "";
        let insideQuotes = false;

        for (let charIndex = 0; charIndex < line.length; charIndex++) {
            const char = line[charIndex];
            const nextChar = line[charIndex + 1];

            if (char === '"' && insideQuotes && nextChar === '"') {
                current += '"';
                charIndex++;
            } else if (char === '"') {
                insideQuotes = !insideQuotes;
            } else if (char === "," && !insideQuotes) {
                result.push(current.trim());
                current = "";
            } else {
                current += char;
            }
        }

        result.push(current.trim());
        return result;
    }
    

    const fileInputJson = document.getElementById("importJson");
        fileInputJson.addEventListener("change", async function () {
            const file = fileInputJson.files[0];
            if (file && file.name.endsWith(".json")) {
                importTestData = await handleJsonFile(file);
                importData(importTestData);
            } else {
                alert("Please select a JSON file.");
            }
        });

    /*
        Construieste continutul importat asociat filei Json. Aici parsarea informatiei e mai simpla,
        intrucat Javascript-ul are optiunea asta built in, aici trebuie doar construit continului 
        testului
    */

    async function handleJsonFile(file) {
        const content = await file.text();
        const data = JSON.parse(content);

        return {
            lectie: Number(data.lectie ?? ""),
            timp_limita: Number(data.timp_limita ?? 0),
            punctaj_maxim: Number(data.punctaj_maxim ?? 0),
            punctaj_minim: Number(data.punctaj_minim ?? 0),
            premiu: null,

            intrebari: (data.intrebari ?? []).map(intrebare => ({
                textul_intrebarii: String(encodeHTML(intrebare.textul_intrebarii)) ?? "",
                imagine_asociata: null,
                alegeri_multiple: Boolean(intrebare.alegeri_multiple),
                punctaj: Number(intrebare.punctaj ?? 0),

                optiuni: (intrebare.optiuni ?? []).map(optiune => ({
                    textul_optiunii: String(encodeHTML(optiune.textul_optiunii)) ?? "",
                    este_corecta: Boolean(optiune.este_corecta ?? false)
                }))
            }))
        };
    }

    /*
        Preia datele importate, fie din CSV, fie din JSON. Va completa toate randurile cu datele nou
        adaugate, similar cu functia reload. Aici a fost nevoie de o separare a functiilor intrucat
        reload se ocupa strict de intrebari si optiuni, iar aici import si alte date precum lectia,
        timpul limita si punctajele, care in mod normal erau pastrate in backend. In plus,face impartirea
        responsabilitatilor ceva mai clara

    */

    function importData(test) {
        document.querySelector('[name="lectie"]').value = test.lectie ?? "";
        document.querySelector('[name="timp_limita"]').value = test.timp_limita ?? "";
        document.querySelector('[name="punctaj_maxim"]').value = test.punctaj_maxim ?? "";
        document.querySelector('[name="punctaj_minim"]').value = test.punctaj_minim ?? "";

        document.getElementById("fields-container").innerHTML = "";
        questionIndex = 0;
        question_has_image = [];
        currQuestion = 0;

        test.intrebari.forEach((intrebare, index_intrebare) => {
            adaugaIntrebari();

            const textareaIntrebare = document.querySelector(`[name="intrebari[${index_intrebare}]"]`);

            textareaIntrebare.value = intrebare.textul_intrebarii ?? "";

            const inputPunctaj = document.querySelector(`[name="punctaj_intrebare[${index_intrebare}]"]`);

            inputPunctaj.value = intrebare.punctaj ?? "";

            const checkboxAlegeri = document.querySelector(`[name="alegeri[${index_intrebare}]"]`);

            checkboxAlegeri.checked = intrebare.alegeri_multiple;

            intrebare.optiuni.forEach((optiune, index_optiune) => {
                const questionBlock = textareaIntrebare.closest(".field");

                const addOptionButton = questionBlock.querySelector('button[onclick^="adaugaOptiuni"]');

                adaugaOptiuni(addOptionButton, index_intrebare);

                const textareaOptiune = document.querySelector(
                    `[name="optiuni[${index_intrebare}][${index_optiune}]"]`
                );

                textareaOptiune.value = optiune.textul_optiunii ?? "";

                const checkboxCorect = document.querySelector(
                    `[name="valoare_adevar[${index_intrebare}][${index_optiune}]"]`
                );

                checkboxCorect.checked = optiune.este_corecta;
            });
        });

        actualizeazaPreview();
    }
        

    window.onload = fetchFormData;

    async function fetchFormData() {

        let createTestResponse = await globalApiFetch(apiPath + testApiPath + loadDataApi);

        if(!createTestResponse.ok){
            console.error(createTestResponse.status);
            console.error(createTestResponse.statusText);
            return;
        }
        formData = await createTestResponse.json();

        if(formData==null){
            console.log("No data");
            return;
        }
        reloadData(formData)

    }

function reloadData(formData){

    const intrebari = formData['question-field'] ?? [];

    document.getElementById('fields-container').innerHTML = '';
    questionIndex = 0;
    question_has_image = [];

    intrebari.forEach((intrebare, index_intrebare) => {

        adaugaIntrebari();

        const questionFields = document.querySelectorAll('textarea[name^="intrebari["]');
        const currentQuestionField = questionFields[questionFields.length - 1];

        currentQuestionField.value = intrebare.textul_intrebarii ?? '';

        const punctajeFields = document.querySelectorAll('input[name^="punctaj_intrebare["]');
        const currentPunctajField = punctajeFields[punctajeFields.length - 1];

        if(currentPunctajField){
            currentPunctajField.value = intrebare.punctaj ?? '';
        }

        if(parseInt(intrebare.alegeri_multiple) === 1){

            const checkboxAlegeri = document.getElementById(`alegeri_${index_intrebare}`);

            if(checkboxAlegeri){
                checkboxAlegeri.checked = true;
            }
        }
        if(intrebare.imagine_asociata){

            const questionBlock = currentQuestionField.closest('.field');
            const addImageButton = questionBlock.querySelector(`#btnAdaugaImagine_${index_intrebare}`);

            if(addImageButton){

                adaugaImagineIntrebare(addImageButton, index_intrebare);
                const fileInput = questionBlock.querySelector('input[type="file"]');
                if(fileInput){
                    fileInput.dataset.previewUrl = intrebare.imagine_asociata;
                }
                
            }
        }

        const optiuni = intrebare['option-field'] ?? [];
        optiuni.forEach((optiune, index_optiune) => {
            const buttonsOptiuni = document.querySelectorAll('button[onclick^="adaugaOptiuni"]');
            const currentButton = buttonsOptiuni[buttonsOptiuni.length - 1];
            if(currentButton){
                adaugaOptiuni(currentButton, index_intrebare);
            }


            const optionFields = document.querySelectorAll(`textarea[name^="optiuni[${index_intrebare}]"]`);

            const currentOptionField = optionFields[optionFields.length - 1];

            if(currentOptionField){
                currentOptionField.value = optiune.textul_optiunii ?? '';
            }


            if(parseInt(optiune.este_corecta) === 1){
                const checkboxCorect = document.querySelector(
                    `input[name="valoare_adevar[${index_intrebare}][${index_optiune}]"]`
                );

                if(checkboxCorect){
                    checkboxCorect.checked = true;
                }
            }
        });
    });

    actualizeazaPreview();
}
    

    function actualizeazaPreview() {
        const data = new FormData();
        document.querySelectorAll('#formTest input[type="text"], input[type="number"], #formTest textarea, #formTest select')
        .forEach(input => data.append(input.name, input.value));

        document.querySelectorAll('#formTest input[type="hidden"]')
        .forEach(input => data.append(input.name, input.value));

        document.querySelectorAll('#formTest input[type="checkbox"]')
        .forEach(input => {
                if (input.checked){
                    data.append(input.name, input.value);
            }
            });
    
        let imgIdx = 0;
        document.querySelectorAll('input[name="imagine_asociata[]"]').forEach(input => {
            if (input.dataset.previewUrl) {
                data.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
            imgIdx++;
        });

        const premiuInput = document.querySelector('input[name="premiu"]');
        if (premiuInput && premiuInput.dataset.previewUrl) {
        data.append('premiu_preview', premiuInput.dataset.previewUrl);
        }
    
        globalApiFetch(`${apiPath}${testApiPath}${previewApi}`, {
            method: 'POST',
            body: data
        })
        .then(response => response.json()) 
        .then(responseJson => {
            testData = responseJson;
            console.log(testData);
            renderPreview(testData);
        })
        .catch(error => {
            console.error('Preview fetch failed:', error);
        });
    }

    function renderPreview(testData) {
    const container = document.getElementById('preview-continut');
    container.innerHTML = '';

    if (!testData['question-field'] || testData['question-field'].length === 0) {
        container.innerHTML = '<p class="preview-placeholder">Adauga intrebari pentru a putea vedea preview-ul...</p>';
        return;
    }
    setQuestionData(testData);
    renderQuestion(testData['question-field'][currQuestion], currQuestion);
    
}

    function adaugaPremiu() {
        if(prize_exists){
            return;}

        const container = document.getElementById('fields-container');
        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Premiu</label>
            <div class="prize_field">
                <input type="file" name="premiu" accept="image/*">
            </div>
            <button type="button" 
                    onclick="stergeCampPremiu(this)" 
                    class="btn-delete">- Premiu</button>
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
            <label>Optiunea ${index+1}</label>
            <div class="option_field">
                <textarea name="optiuni[${q_index}][${index}]"></textarea>
                <label class="checkbox-label">
                <input  type="checkbox" 
                        name="valoare_adevar[${q_index}][${index}]" 
                        value="1"
                        class="editor-checkbox">
                        <span>Răspuns corect?</span>
                </label>
            <input type="hidden" name="numar_campuri[]" value="4">
            <button type="button" 
                    onclick="stergeOptiune(this, ${q_index})"
                    class="btn-delete">- Optiune</button>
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
            <label>Intrebarea ${q_index+ 1}</label>
            <div class="question_field">
                <textarea name="intrebari[${index}]"></textarea>
                <label>Punctaj</label>
                <input type="number" name="punctaj_intrebare[${index}]" placeholder="Punctaj" min="1" max="100" required>
                <label class="checkbox-label">
                <input  type="checkbox" 
                        name="alegeri[${index}]"
                        id="alegeri_${index}"
                        class="editor-checkbox">
                        <span>Intrebarea are alegeri multiple</span>
                </label>
                <input type="file" name="imagine_asociata[]" style="display:none;">
            <div class="question-container"></div>
            <input type="hidden" name="numar_campuri[]" value="3">
            <button type="button" 
                    onclick="stergeIntrebare(this)" 
                    class = "btn-delete">- Intrebare</button>
            <button type="button" id="btnAdaugaImagine_${index}" 
                                onclick="adaugaImagineIntrebare(this, ${index})">+ Imagine</button>
            <button type="button" 
                    id="stergeImagineIntrebare_${index}"
                    onclick="stergeImagineIntrebare(this, ${index})" 
                    style="display:none;"
                    class="btn-delete">- Imagine</button>
            <button type="button" onclick="adaugaOptiuni(this, ${index})">+ Opțiune</button>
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
        actualizeazaPreview();
    }

    function stergeIntrebare(btn){
        btn.closest('.field').remove();
        renumeroteazaIntrebari();
        actualizeazaPreview();
    }

    function stergeOptiune(btn, q_index){
        const optionField = btn.closest('.field');
        const questionField = optionField.parentElement.closest('.field');
        optionField.remove();
        renumeroteazaOptiuni(questionField, q_index);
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
        input.value = '';
        delete input.dataset.previewUrl;
        input.style.display = 'none';

        addImg.style.display = 'inline-block';
        btn.style.display = 'none';

        question_has_image[q_index] = false;

        actualizeazaPreview();
        console.log("Intrebarea" + q_index + " has image=" + question_has_image[q_index]);
    }

    function stergeCampPremiu(btn) {
        btn.closest('.field').remove();
        prize_exists = false;
        document.getElementById('btnAdaugaPremiu').style.display = 'inline-block';
    }

function renumeroteazaIntrebari() {
    document.querySelectorAll('#fields-container > .field').forEach((field, i) => {
        const label = field.querySelector('label');
        if (label){
            label.childNodes[0].textContent = `Intrebarea ${i + 1}`;
        }
        field.querySelector('textarea[name^="intrebari"]')
            ?.setAttribute('name', `intrebari[${i}]`); //optional chaining, inlocuieste if not null 
        field.querySelector('input[name^="punctaj_intrebare"]')
            ?.setAttribute('name', `punctaj_intrebare[${i}]`);
        field.querySelector('input[name^="alegeri"]')
            ?.setAttribute('name', `alegeri[${i}]`);
        field.querySelector('input[name^="alegeri"]')
            ?.setAttribute('id', `alegeri_${i}`);
        renumeroteazaOptiuni(field, i);
    });
}

function renumeroteazaOptiuni(questionField, q_index) {
    questionField.querySelectorAll('.question-container > .field').forEach((field, j) => {
        const label = field.querySelector('label');
        if (label){
            label.childNodes[0].textContent = `Optiunea ${j + 1}`;
        }

        field.querySelector('textarea[name^="optiuni"]')
            ?.setAttribute('name', `optiuni[${q_index}][${j}]`);
        field.querySelector('input[name^="valoare_adevar"]')
            ?.setAttribute('name', `valoare_adevar[${q_index}][${j}]`);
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
                }
                actualizeazaPreview();
            });
        });

        div.querySelectorAll('input[type="checkbox"]').forEach(el => {
            el.addEventListener('change', actualizeazaPreview);
        });
        div.querySelectorAll('input[type="number"]').forEach(el => {
            el.addEventListener('input', actualizeazaPreview);
        });
    }

function setQuestionData(testData){
    firstQuestionId = testData['question-field'][0].id;
    questionCount = testData['question-field'].length;
    if(currQuestion>questionCount){
        currQuestion=0;
    }
    console.log(firstQuestionId);
    console.log(questionCount);
}


function nextQuestion(){
    if(currQuestion>=questionCount-1){
        return;
    }
    currQuestion++;
    let question = testData['question-field'][currQuestion]
    renderQuestion(question, currQuestion);
}

function previousQuestion(){
    if(currQuestion==0){
        return;
    }
    currQuestion--;
    let question = testData['question-field'][currQuestion]
    renderQuestion(question, currQuestion);
}

function renderQuestion(question, index){
    if(question==null){
        console.log("No question");
        return;
    }

    const container = document.getElementById('preview-continut');
    if(!container){
        console.log("ERROR! Nu exista containerul");
        return;
    }

    const text_intrebare = encodeHTML(question.textul_intrebarii);
    const imagine_intrebare = question.imagine_asociata ?? '';
    const isMultiChoice = question.alegeri_multiple;

    const div = document.createElement('div');
    div.className = 'question_field';

    const hasImage = imagine_intrebare && imagine_intrebare.length > 0;
    const contentClass = hasImage ? "question_content" : "no_image_question_content";

    container.innerHTML = `
            <p class="question_counter">Intrebarea ${index+1} (${question.punctaj} puncte)</p>
            <div class=${contentClass}>
                <div class="preview_question_display">
                    <button type="button" 
                            onclick="previousQuestion()"
                            ${index==0 ? `disabled` : ``}>${LEFT_ARROW}</button>
                    <div class="preview_question_box">
                    <p>${text_intrebare}</p>
                    </div>
                    <button type="button" 
                            onclick="nextQuestion()"
                            ${index==questionCount-1 ? `disabled` : ``}>${RIGHT_ARROW}</button>
                </div>
                ${hasImage ? 
                `<div class = "preview_imagine_intrebare_container" id="preview_image_container_${index}"></div>` : ''
                }
                <div class = "preview_option_container" id = "option_field_${index}"></div>
            </div>
            `;

    if (hasImage) {
        const imageContainer = document.getElementById(`preview_image_container_${index}`);

        const img = document.createElement('img');
        img.src = imagine_intrebare;
        img.className = 'imagine_intrebare';
        img.alt = 'Imagine intrebare';

        imageContainer.appendChild(img);
    }
    //console.log(imagine_intrebare);

    let index_optiune = 0;
    question['option-field'].forEach(option => {
        addOption(option, index, index_optiune, isMultiChoice, question.id);
        index_optiune++;
    });
}

function addOption(option, index_intrebare, index_optiune, isMultiChoice){
    if(option==null){
        console.log("No option");
        return;
    }
    console.log("Multichoice: " + isMultiChoice);

    const container = document.getElementById('option_field_' + index_intrebare);

    if(!container){
        console.log("ERROR! Nu exista containerul");
        return;
    }

    const textOptiune = encodeHTML(option.textul_optiunii);
    const div = document.createElement('div');
    div.className = "preview_option_field_test";

    const type = isMultiChoice == 1 ? "checkbox" : "radio";
    const name = isMultiChoice == 1
    ? `optiune_aleasa[${index_intrebare}][${index_optiune}]`
    : `optiune_aleasa[${index_intrebare}]`;

    div.innerHTML = `
        <div class = "preview_option_field_label">
            <input type=${type} 
            name=${name} 
            id="alegeri_test_${index_intrebare}_${index_optiune}"
            value = ${option.id}>
            <span class="option_text">${textOptiune}</span>
         </div>
        `;

    container.appendChild(div);
}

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