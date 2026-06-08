const base_path = window.APP_BASE_PATH;
const apiPath = base_path + "/api";
const testApiPath = "/test"
const testAttemptApiPath = "/test-attempt"
const submitTestApi = "/submit";
const startTestApi = "/start"

const RIGHT_ARROW = "→";
const LEFT_ARROW = "←";

let questionCount;
let currQuestion = 0;
let testData;
let raspunsuri = {};
const currentDate = new Date();
let timestamp = currentDate.getTime();
let testId;

let timerInterval = null;


/*
     Event listener pentru afisarea paginii. Daca pagina a fost restaurata din cache, se va asigura ca timerul testului va fi singurul
     element ce necesita actualizare, pentru a preveni eventuale inconsistente ale timerul cand utilizatorul se intoarce pe pagina
     de test care a fost anterior si salvata in cache

*/

window.addEventListener('pageshow', (event) => {
    if (event.persisted && testData) {
        const timerEl = document.getElementById("timer");
        timerEl.textContent = "-- : --";
        startTimer(testData.timp_limita, new Date(testData.time_of_start.replace(" ", "T")).getTime());
    }
});


/*
    Transforma timpul ramas in formatul mm : ss, adica minute : secunde, pentru a fi afisat in 
    portiunea de timer a paginii. Pentru numere formate dintr-o singura cifra, se adauga un 0
    in fata lor pentru a pastra un format unitar. 

*/

function timerString(timeLeft){
    //console.log(timeLeft);
    let minutes = Math.floor(timeLeft/60);
    let seconds = timeLeft%60;
    if(minutes<10){
        minutes = "0" + minutes;
    }
    if(seconds<10){
        seconds = "0" + seconds;
    }
    return minutes+ " : " + seconds
}

/*

    Porneste un timer care scade in fiecare secunda, si actualizeaza portiunea de timer a paginii cu timpul ramas. 
    La expirarea timpului, timerul este oprit, iar testul este trimis automat. Daca durata de timp a testului este negativa, 
    aceasta va fi infinita, fiind specifica administratorilor.

*/

    function startTimer(duration, time_of_start) {

        if(timerInterval!==null){
                clearInterval(timerInterval);
                timerInterval = null;
            }

        const timerEl = document.getElementById("timer");
        if(duration<0){
                timerEl.textContent = "Nelimitat";
                return;
            }
        let elapsed = Math.floor((Date.now() - time_of_start)/1000);
        let timeLeft = duration - elapsed;
        if(timeLeft<=0){
            submitTest();
        }
        //console.log(Date.now());
        
        

        timerInterval = setInterval(() => {
            timerEl.textContent = timerString(timeLeft >= 0 ? timeLeft : 0);

            timeLeft--;

            if (timeLeft < 0) {
            clearInterval(timerInterval);
            submitTest();
            }
        }, 1000);
    }


/* 
    Functie helper pentru a prelua id-ul din path. Se asigura ca id-ul este un numar valid. Se opreste cand gaseste prima valoare
    numerica din link

*/
async function getTestId(){
    const parts = window.location.pathname.split('/');

    return testId = parts.find(part => {
        const id = Number(part);
        return Number.isInteger(id) && id > 0;
    });
}

/*
    Functie utilizata pentru a prelua informatiile despre testul actual si pentru a incepe un test attempt. Salveaza datele despre
    intrebari, randeaza prima intrebare si timerul

*/

async function fetchData() {
    //console.log('testFetch');
    let params = new URL(document.location.toString()).searchParams;
    testId = await getTestId();

    if (!testId || testId < 0) {
        console.error('Missing test id in URL');
        console.error('Current pathname:', window.location.pathname);
        return;
    }

    let testResponse = await globalApiFetch(apiPath + testApiPath + "/" + encodeURIComponent(testId) + startTestApi);
    if(!testResponse.ok){
        console.error(testResponse.status);
        console.error(testResponse.statusText);
        return;
    }
    testData = await testResponse.json();

    //console.log(testData);

    setQuestionData(testData);
    renderQuestion(testData['question-field'][currQuestion], currQuestion);

    // Transforma formatul primit din baza de date in unix time
    startTimer(testData.timp_limita, new Date(testData.time_of_start.replace(" ", "T")).getTime()); 
}

// Functie helper pentru preluarea datelor specifice testului. Momentan, salveaza numarul total de intrebari.
function setQuestionData(testData){
    questionCount = testData['question-field'].length;
}


// Functie helper pentru randarea urmatoarei intrebari, daca exista
function nextQuestion(){
    if(currQuestion>=questionCount-1){
        return;
    }
    currQuestion++;
    let question = testData['question-field'][currQuestion]
    renderQuestion(question, currQuestion);
}

// Functie helper pentru randarea intrebarii anterioare, daca exista
function previousQuestion(){
    if(currQuestion==0){
        return;
    }
    currQuestion--;
    let question = testData['question-field'][currQuestion]
    renderQuestion(question, currQuestion);
}



// Functie pentru randarea intrebarii
function renderQuestion(question, index){
    if(question==null){
        console.log("No question");
        return;
    }

    const container = document.getElementById('test_container');
    if(!container){
        console.log("ERROR! Nu exista containerul");
        return;
    }

    const text_intrebare = encodeHTML(question.textul_intrebarii);
    const imagine_intrebare = encodeHTML(question.imagine_asociata);
    const isMultiChoice = question.alegeri_multiple;

    const hasImage = imagine_intrebare && imagine_intrebare.length > 0;
    const contentClass = hasImage ? "question_content" : "no_image_question_content";

    /* 
        Va randa counterul intrebarii + punctajul separat, fiind intr-un container separat de restul intrebarii, utilizat in randarea 
        timerului, a butonului de finalizare si counterului intrebarii + punctajul acesteia. Acest lucru este util pentru pozitionarea
        acestor elemente deasupra textului intrebarii

    */
    const questionCounter = document.getElementById('question_counter');
    questionCounter.innerHTML = `
        <span>Intrebarea ${index+1} </span>
        <span class="question_score">(${question.punctaj} puncte) </span>`
    
    /*
        Randeaza continutul intrebarii in sine. Unele aspecte ale paginii vor fi diferite in functie de factori precum:
            - Existenta unei imagini asociate intrebarii
            - Intrebarea curenta

    */
    const div = document.createElement('div');
    div.className = 'question_field';

    container.innerHTML = `
            <div class=${contentClass}>
                <div class="question_display">
                    <button type="button"  
                            onclick="previousQuestion()"
                            ${index==0 ? `disabled` : ``}>${LEFT_ARROW}</button>
                    <div class="question_box">
                    <p>${text_intrebare}</p>
                    </div>
                    <button type="button" 
                            onclick="nextQuestion()"
                            ${index==questionCount-1 ? `disabled` : ``}>${RIGHT_ARROW}</button>
                </div>
                ${hasImage ?
                `<div class = "imagine_intrebare_container">
                <img src=${base_path}/${imagine_intrebare} class="imagine_intrebare" alt="imagine">
                </div>`
                : ``
                }
                <div class = "option_container" id = "option_field_${index}"></div>
            </div>
            `;

    //  Randeaza fiecare optiune asociata intrebarii
    let index_optiune = 0;
    question['option-field'].forEach(option => {
        addOption(option, index, index_optiune, isMultiChoice, question.id);
        index_optiune++;
    });
    renderSubmitButton();
}

// Functie pentru randarea optiunilor
function addOption(option, index_intrebare, index_optiune, isMultiChoice){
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
    div.className = "option_field_test";

    /*
        Randeaza continutul optiunii in sine. Unele aspecte vor fi diferite in functie de te tipul intrebarii asociate
        (single/multi choice)

    */

    const type = isMultiChoice == 1 ? "checkbox" : "radio";
    const name = isMultiChoice == 1
    ? `optiune_aleasa[${index_intrebare}][${index_optiune}]`
    : `optiune_aleasa[${index_intrebare}]`;

    div.innerHTML = `
    <label class="option_field_label">
        <input
        type="${type}"
        name="${name}"
        id="alegeri_test_${index_intrebare}_${index_optiune}"
        value="${option.id}">
        <span class="option_text">${textOptiune}</span>
    </label>
    `;

    container.appendChild(div);

    /*
        Bifeaza optiunea, daca exista deja raspunsuri pentru intrebarea aleasa si id-ul asociat optiunii este acelasi cu cel bifat
        de utilizator anterior
    */

    const input = div.querySelector('input');
    if(raspunsuri[index_intrebare] && raspunsuri[index_intrebare].includes(option.id)){
        input.checked = true;
    }

    /*
        Ataseaza un listener fiecarui input. Pentru intrebarile multichoice, sa creeaza un array de alegeri asociate intrebarii,
        pentru intrebarile single choice se salveaza doar o singura optiune pentru fiecare intrebare.

        Daca inputul este selectat, acesta va fi memorat in array. In caz controrar, va fi eliminat 
        Util pentru salvarea raspunsurilor intre intrebari, altfel s-ar pierde de fiecare data cand schimbam intrebarea.

    */
    input.addEventListener('change', () => {
        if(isMultiChoice == 1){
            if(!raspunsuri[index_intrebare]){
                    raspunsuri[index_intrebare] = [];
                }
            if(input.checked){
                raspunsuri[index_intrebare].push(option.id);
            } else {
                raspunsuri[index_intrebare] = raspunsuri[index_intrebare].filter(id => id !== option.id);
            }
        } else {
            raspunsuri[index_intrebare] = [option.id];
        }
    });

}

// Randeaza butonul de finalizare, pentru ultima intrebare din test
function renderSubmitButton(){
    const container = document.getElementById("submitButton");
    if(currQuestion!=questionCount-1){
        container.innerHTML = ``;
        return;
    }
    container.innerHTML = `<button type="button" onclick="submitTest()">Finalizează</button>`;

}

    /* 
        Are loc submiterea testului, trimitand catre backend optiunile alese de utilizator, preluate din array-ul de raspunsuri,
        utilizat pentru a memora optiunile alese de utilizator pe parcursul testului. Apoi, asteapta rezultatu final din backend
        si redirectioneaza utilizatorul catre pagina cu rezultatul obtinut, sau pe pagina de pornire, daca a avut loc o eroare
        in salvarea datelor.

    */
async function submitTest() {
    const response = await globalApiFetch(
        `${apiPath}${testAttemptApiPath}/${encodeURIComponent(testData['test_attempt'])}${submitTestApi}`,
        {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                optiune_aleasa: raspunsuri
            })
        }
    );

    const result = await response.json();

    if (result.redirect) {
        window.location.href = result.redirect;
    } else {
        window.location.href = base_path;
    }
}

fetchData();
