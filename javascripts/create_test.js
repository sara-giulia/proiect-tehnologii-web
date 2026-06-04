const base_path = window.APP_BASE_PATH; 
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

let questionCount;
let currQuestion = 0;
let testData = null;
let importTestData = null;

const form = document.getElementById('formTest');
const fileInputCSV = document.getElementById("importCSV");
const fileInputJson = document.getElementById("importJson");

initEventListeners();
    

function initFormInputEventListeners(){

    /* 
        Adauga event listenuri pe inputuri si schimbari asupra campurilor din formularul de editare al testelor, care va actualiza 
        datele din preview cu fiecare schimbare

    */

    document.querySelectorAll('#formTest input[type="text"], #formTest input[type="number"], #formTest textarea, #formTest select')
    .forEach(el => {
            el.addEventListener('input', actualizeazaPreview);
            el.addEventListener('change', actualizeazaPreview);
        });

    /*
        Ataseaza event listener-uri pe inputurile de tip file (cu exceptia celor asociate filelor de tip JSON si CSV pentru import).
        Cand este selectata o imagine, creeaza un URL temporar de tip blob si il salveaza pe input pentru a fi folosit in preview.
    */

    document.querySelectorAll('input[type="file"]:not(#importJson):not(#importCSV)').forEach(input => {
            input.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                }
                actualizeazaPreview();
            });
        });

    }

    /*
        Preia formularul clasic de pe pagina si adauga un event listener asupra actiunii de submit, care va opri comportamentul
        default al acestuia (care presupunea resetarea paginii), trimite datele catre backend prin entrypointul 

            POST /api/create-test/save

        Daca raspunsul primit a nu a fost unul de succes, se va afisa un mesaj de eroare corespunzator, altfel creatorul va fi
        directionat catre un link primit de backend. Pentru lectii publice, acesta va fi trimis catre pagina lectiei publice,
        unde optiunea de a da testul va fi vizibila.

    */

    function initFormEventListener(){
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
    }

    /*
        Adauga event listener pentru importul de file JSON, care va asigura completarea campurilor si actualizarea fisierelor.
        Se vor accepta exclusiv fisiere de tip .JSON. Dupa importarea datelor, se va goli inputul pentru a permite reincarcarea
        fisierului.

    */

    function initJSONEventListener(){
        fileInputJson.addEventListener("change", async function () {
            const file = fileInputJson.files[0];
            if (file && file.name.endsWith(".json")) {
                importTestData = await handleJsonFile(file);
                importData(importTestData);
                fileInputJson.value = "";
            } else {
                alert("Va rugam selectati un fisier JSON.");
            }
        });
    }

    /*
        Adauga event listener pentru importul de file CSV, care va asigura completarea campurilor si actualizarea fisierelor.
        Se vor accepta exclusiv fisiere de tip .csv. Dupa importarea datelor, se va goli inputul pentru a permite reincarcarea
        fisierului.

    */
    
    function initCSVEventListener(){
        fileInputCSV.addEventListener("change", async function () {
            const file = fileInputCSV.files[0];
            if (file && file.name.endsWith(".csv")) {
                importTestData = await handleCsvFile(file);
                //console.log(importTestData);
                importData(importTestData);
                fileInputCSV.value = "";
            } else {
                alert("Va rugam selectati un fisier CSV.");
            }
        });
    }

    // Instantiaza toate event listenurile de pe pagina.
    function initEventListeners(){
        initFormInputEventListeners();
        initFormEventListener();
        initCSVEventListener();
        initJSONEventListener();
        
    }

    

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


    /*
        Functie usor outdated. 

        Se creeaza un obiect de tip FormData, in care se va salva datele la un moment dat din formularul testului, care vor fi trimise
        catre backend pentru a a construi un JSON corespunzator, care va fi utilizat mai apoi de metoda "renderPreview" pentru a 
        randa efectiv schimbarile facute

    */

    function actualizeazaPreview() {
        const data = new FormData();

        document.querySelectorAll('#formTest input[type="text"], #formTest input[type="number"], #formTest textarea, #formTest select')
        .forEach(input => data.append(input.name, input.value));

        document.querySelectorAll('#formTest input[type="checkbox"]')
        .forEach(input => {
                if (input.checked){
                    data.append(input.name, input.value);
            }
            });
    
        // Se adauga blobul creat pentru preview-uri
        let imgIdx = 0;
        document.querySelectorAll('input[name="imagine_asociata[]"]').forEach(input => {
            if (input.dataset.previewUrl) {
                data.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
            imgIdx++;
        });

        // Oarecum redundant in momentul actual, insa poate fi relevanta mai tarziu.
        const premiuInput = document.querySelector('input[name="premiu"]');

        if (premiuInput && premiuInput.dataset.previewUrl) {
            data.append('premiu_preview', premiuInput.dataset.previewUrl);
        }

        // POST /api/create-test/preview
        globalApiFetch(`${apiPath}${testApiPath}${previewApi}`, {
            method: 'POST',
            body: data
        })
        .then(response => response.json()) 
        .then(responseJson => {
            testData = responseJson;
            //console.log(testData);
            renderPreview(testData);
        })
        .catch(error => {
            console.error('Preview fetch failed:', error);
        });
    }

    /*
        Preia datele din formular si va randa preview-ul, atata timp cat exista intrebari, altfel se va afisa un mesaj informational.
        Functia va randa o singura intrebare deodata, iar administratorul are posibilitatea de a naviga prin ea, asemanator unui 
        test real

    */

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

    /*
        Functie de randare a intrebarii, in mod asemanator felului in care aceasta este realizata dintr-o pagina reala de teste.
        Randarea depinde de factori precum:
            - existenta imaginii
            - intrebarea curent pentru a fi randata
        
        Se iau mai departe fiecare optiune in pare, care vor fi randate corespunzator tipului intrebarii, care poate fi singlechoice
        sau multichoice

    */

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
            renderOption(option, index, index_optiune, isMultiChoice);
            index_optiune++;
        });
    }

    /*
        Functie de randare a optiunilor unei intrebari, asemanator unei pagini de test reala.
        Randarea optiunii depinde de tipul intrebarii, daca e single choice sau multichoice, cele doua fiind vizual diferite.

    */
    function renderOption(option, index_intrebare, index_optiune, isMultiChoice){
        if(option==null){
            console.log("No option");
            return;
        }
        //console.log("Multichoice: " + isMultiChoice);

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

    /*
        Gestioneaza actiunea de adaugare de primii, practic, randeaza un input care accepta strict imagini si un buton de stergere
        al campului. Poate fi apelat atata timp cat premiul nu exista.

    */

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

    /*
        Functie de randare a optiunilor din interiorul interfetei de editare, adaugate dinamic din interiorul formularului.
        Optiunile vor fi asociate unei intrebari primite ca parametru. Apoi se adauga un listener pe optiune, care va fi asigura
        actualizarea previzualizarii de fiecare data cand un utilizator schimba datele din aceasta.

    */

    function adaugaOptiuni(btn, q_index) {
        const container = btn.closest('.field').querySelector('.question-container');
    
        const index = container.querySelectorAll(`textarea[name^="optiuni[${q_index}]"]`).length;

        const div = document.createElement('div');

        div.className = 'field';
        div.id = `option_${q_index}_${index}`;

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
            <button type="button" 
                    onclick="stergeOptiune(this, ${q_index})"
                    class="btn-delete">- Optiune</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview();
    }

    /*
        Functie de randare a intrebarilor din interiorul interfetei de editare, adaugate dinamic din interiorul formularului.
        Se adauga intrebarea intr-un array `question_had_image`, care va verifica toate intrebarile cu imagini asociate si adauga 
        un listener pe intrebare, care va fi asigura actualizarea previzualizarii de fiecare data cand un utilizator schimba datele 
        din aceasta.

    */

    function adaugaIntrebari() {
        
        const container = document.getElementById('fields-container');
    
        const index = document.querySelectorAll('#fields-container .question_field textarea[name^="intrebari["]').length;
        const div = document.createElement('div');

        div.className = 'field';
        div.id = `question_${index}`;

        div.innerHTML = `
            <label>Intrebarea ${index + 1}</label>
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
            <button type="button" 
                    onclick="stergeIntrebare(this, ${index})" 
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
        questionIndex = index + 1;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview();
    }

    /*
        Gestioneaza butonul de adaugare de imagine asociata. Aceasta va randa un input de preluare a fisierelor si un buton pentru
        a elimina imaginea asociata intrebarii. Utilizatorul va fi trimis catre input automat.

    */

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
        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        actualizeazaPreview();
    }

    // Sterge field-ul asociate unei intrebari, renumeroteaza intrebarile si actualizeaza previzualizarea.
    function stergeIntrebare(btn, q_index){
        btn.closest('.field').remove();
        renumeroteazaIntrebari();
        actualizeazaPreview();
    }

    // Sterge field-ul asociate unei intrebari, renumeroteaza intrebarile si actualizeaza previzualizarea.
    function stergeOptiune(btn, q_index){
        const optionField = btn.closest('.field');
        const questionField = optionField.parentElement.closest('.field');
        optionField.remove();
        renumeroteazaOptiuni(questionField, q_index);
        actualizeazaPreview();
    }

    /*
         Sterge imaginea asociata unei intrebari, blobul utilizat de preview, ascunde butonul de stergere al imaginii si il redeseaza pe
        cel de adaugare, ca mai apoi sa actualizeze previzualizare

    */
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
        //console.log("Intrebarea" + q_index + " has image=" + question_has_image[q_index]);
    }

    
    // Sterge campul asociat premiului
    function stergeCampPremiu(btn) {
        btn.closest('.field').remove();
        prize_exists = false;
        document.getElementById('btnAdaugaPremiu').style.display = 'inline-block';
    }

    /*
        Metoda utilizata in renumerotarea intrebarilor. Se aleg strict field-urile asociate intrebarilor, si se reconstruieste
        continutul intrebarilor astfel:
            - Se renumeroteaza intrebarile si din cadrul formularelor
            - Se actulizeaza id-ul intrebarii in urma numerotarii\
            - Actualizeaza informatii critice pentru citirea datelor din backend corespunzator indexului actualizat
            - Actualizeaza functionarea butoanelor pentru a corespunde intrebarii cu indexul actualizat
        
        Totodata, se actualizeaza si `question_has_image` pentru a memora un array actualizat care contine numarul corespunzator
        de intrebari si informatia corespunzatoare despre existenta unei imagini asociate in cadrul acestora.

    */

    function renumeroteazaIntrebari() {
        const imageState = [];
        let questionTotal = 0;

        Array.from(document.querySelectorAll('#fields-container > .field'))
            .filter(field => field.querySelector('.question_field'))
            .forEach((field, indexIntrebare) => {
                questionTotal = indexIntrebare + 1;
                const label = field.querySelector('label');
                if (label){
                    label.childNodes[0].textContent = `Intrebarea ${indexIntrebare + 1}`;
                }
                field.id = `question_${indexIntrebare}`;

                field.querySelector('textarea[name^="intrebari"]')
                    ?.setAttribute('name', `intrebari[${indexIntrebare}]`); 
                field.querySelector('input[name^="punctaj_intrebare"]')
                    ?.setAttribute('name', `punctaj_intrebare[${indexIntrebare}]`);
                field.querySelector('input[name^="alegeri"]')
                    ?.setAttribute('name', `alegeri[${indexIntrebare}]`);
                field.querySelector('input[name^="alegeri"]')
                    ?.setAttribute('id', `alegeri_${indexIntrebare}`);

                const deleteQuestionButton = field.querySelector('button[onclick^="stergeIntrebare"]');
                deleteQuestionButton?.setAttribute('onclick', `stergeIntrebare(this, ${indexIntrebare})`);

                const addImageButton = field.querySelector('button[onclick^="adaugaImagineIntrebare"]');
                if (addImageButton) {
                    addImageButton.id = `btnAdaugaImagine_${indexIntrebare}`;
                    addImageButton.setAttribute('onclick', `adaugaImagineIntrebare(this, ${indexIntrebare})`);
                }

                const deleteImageButton = field.querySelector('button[onclick^="stergeImagineIntrebare"]');
                if (deleteImageButton) {
                    deleteImageButton.id = `stergeImagineIntrebare_${indexIntrebare}`;
                    deleteImageButton.setAttribute('onclick', `stergeImagineIntrebare(this, ${indexIntrebare})`);
                }

                const addOptionButton = field.querySelector('button[onclick^="adaugaOptiuni"]');
                addOptionButton?.setAttribute('onclick', `adaugaOptiuni(this, ${indexIntrebare})`);

                const imageInput = field.querySelector('input[type="file"]');
                imageState[indexIntrebare] = Boolean(
                    imageInput && (imageInput.style.display !== 'none' || imageInput.dataset.previewUrl)
                );

                renumeroteazaOptiuni(field, indexIntrebare);
        });

        question_has_image = imageState;
        questionIndex = questionTotal;
    }

    /*
        Metoda utilizata in renumerotarea optiunilor, asociate unei intrebari specifice. se reconstruieste continutul optiunulor astfel:
            - Se renumeroteaza optiunile si din cadrul formularelor
            - Se actualizeaza id-ul optiunii in urma numerotarii
            - Actualizeaza informatii critice pentru citirea datelor din backend corespunzator indexului actualizat
            - Actualizeaza functionarea butoanelor pentru a corespunde optiunii cu indexul actualizat

    */

    function renumeroteazaOptiuni(questionField, q_index) {
        questionField.querySelectorAll('.question-container > .field').forEach((field, indexOptiune) => {
            const label = field.querySelector('label');
            if (label){
                label.childNodes[0].textContent = `Optiunea ${indexOptiune + 1}`;
            }

            field.querySelector('textarea[name^="optiuni"]')
                ?.setAttribute('name', `optiuni[${q_index}][${indexOptiune}]`);
            field.querySelector('input[name^="valoare_adevar"]')
                ?.setAttribute('name', `valoare_adevar[${q_index}][${indexOptiune}]`);

            field.id = `option_${q_index}_${indexOptiune}`;

            const deleteOptionButton = field.querySelector('button[onclick^="stergeOptiune"]');
            deleteOptionButton?.setAttribute('onclick', `stergeOptiune(this, ${q_index})`);
        });
    }

    /*
        Functie ajutatoare care adauga listen-uri intr-un field care actualizeaza previzualizarea cu fiecare schimbare de date
        din cadrul formularului de teste.

    */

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

    /* 
        Seteaza numarul de intrebari existente pe test. Daca indexul intrebarii curente este mai mic decat numarul de intrebari total
        in momentul respectiv, acesta fie se scade, fie este 0.

    */
    function setQuestionData(testData){

        questionCount = testData['question-field'].length;
        if (currQuestion >= questionCount) {
            currQuestion = Math.max(questionCount - 1, 0);
        }
    }

    // Randeaza urmatoarea intrebarea, daca exista, in cadrul previzualizarii
    function nextQuestion(){
        if(currQuestion>=questionCount-1){
            return;
        }
        currQuestion++;
        let question = testData['question-field'][currQuestion]
        renderQuestion(question, currQuestion);
    }

    // Randeaza intrebarea anterioara, daca exista, in cadrul previzualizarii
    function previousQuestion(){
        if(currQuestion==0){
            return;
        }
        currQuestion--;
        let question = testData['question-field'][currQuestion]
        renderQuestion(question, currQuestion);
    }


    // Functie helper pentru encodarea elementelor de pe pagina.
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
