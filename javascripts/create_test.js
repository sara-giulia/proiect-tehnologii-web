const base_path = window.location.pathname.split('/').slice(0, 2).join('/'); 
const apiPath = base_path + "/api";

const testApiPath = "/create-test";
const loadDataApi = "/load";
const saveDataApi = "/save";
const previewApi = "/preview";
    
    
    document.querySelectorAll('#formTest input[type="text"], #formTest input[type="number"], #formTest textarea, #formTest select').forEach(el => {
        el.addEventListener('input', actualizeazaPreview);
        el.addEventListener('change', actualizeazaPreview);
    });

    let prize_exists = false;
    let question_has_image = [];
    let questionIndex = 0;
    let firstQuestionId;
    let questionCount;
    let currQuestion = 0;
    let testData = null;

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

    const response = await fetch(`${apiPath}${testApiPath}${saveDataApi}`, {
        method: 'POST',
        body: formData
    });

    window.location.href = base_path + testApiPath
    
});

    window.onload = fetchFormData;

    async function fetchFormData() {

        let createTestResponse = await fetch(apiPath + testApiPath + loadDataApi);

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
    
        fetch(`${apiPath}${testApiPath}${previewApi}`, {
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
            <button type="button" onclick="stergeOptiune(this, ${q_index})">Șterge optiune</button>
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
            <button type="button" onclick="stergeIntrebare(this)">Șterge Intrebare</button>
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

    if(imagine_intrebare.length>0){
    container.innerHTML = `
            <p class="question_counter">Intrebarea ${index+1} (${question.punctaj} puncte)</p>
            <div class="question_content">
                <div class="preview_question_display">
                    <button type="button" onclick="previousQuestion()">←</button>
                    <div class="question_box">
                    <p>${text_intrebare}</p>
                    </div>
                    <button type="button" onclick="nextQuestion()">→</button>
                </div>
                <div class = "preview_imagine_intrebare_container">
                    <img src="${imagine_intrebare}" class="imagine_intrebare" alt="prize_icon">
                </div>
                <div class = "preview_option_container" id = "option_field_${index}"></div>
            </div>
            </label>
            `;
    console.log(imagine_intrebare);
    }
    else{
        container.innerHTML = `
        <p class="question_counter">Intrebarea ${index+1} (${question.punctaj} puncte)</p>
        <div class="no_image_question_content">
            <div class="preview_question_display">
                <button type="button" onclick="previousQuestion()">←</button>
                <div class="question_box">
                <p>${text_intrebare}</p>
                </div>
                <button type="button" onclick="nextQuestion()">→</button>
            </div>
            <div class = "preview_option_container" id = "option_field_${index}"></div>
        </div>
        </label>
        `;
    }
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
    div.className = "option_field_test";

    if(isMultiChoice==1){
    div.innerHTML = `
        <label class = "preview_option_field_label">
            <input type="checkbox" 
            name="optiune_aleasa[${index_intrebare}][${index_optiune}]" 
            id="alegeri_test_${index_intrebare}_${index_optiune}"
            value = ${option.id}
            >${textOptiune}
         </label>
        `;
    }
    else{
    div.innerHTML = `
        <label class = "preview_option_field_label">
            <input type="radio" 
            name="optiune_aleasa[${index_intrebare}]" 
            id="alegeri_test_${index_intrebare}_${index_optiune}"
            value = ${option.id}
            >${textOptiune}
        </label>
        `;
    }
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