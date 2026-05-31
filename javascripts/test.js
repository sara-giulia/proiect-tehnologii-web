const base_path = window.location.pathname.split('/').slice(0, 2).join('/');  //Ia locatia curenta, o desparte la /, pastreaza doar primele doua cuvinte, si le uneste cu /
//Primul element va fi gol deoarece il ia ca fiind /, care este eliminat.
const apiPath = base_path + "/api";
const testApiPath = "/test"
const testAttemptApiPath = "/test-attempt"
const submitTestApi = "/submit";
const startTestApi = "/start"

let firstQuestionId;
let questionCount;
let currQuestion = 0;
let testData;
let raspunsuri = {};
const currentDate = new Date();
let timestamp = currentDate.getTime();
let testId;

/*
    Transforma timpul ramas in formatul mm : ss, adica minute : secunde, pentru a fi afisat in 
    portiunea de timer a paginii. Pentru numere formate dintr-o singura cifra, se adauga un 0
    in fata lor pentru a pastra un format unitar. 

*/

function timerString(timeLeft){
    console.log(timeLeft);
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

    Porneste un timer care scade in fiecare secunda, si actualizeaza portiunea de timer a paginii
    cu timpul ramas. La expirarea timpului, timerul este oprit, iar testul este trimis automat.
    Daca durata de timp a testului este negativa, aceasta va fi infinita, fiind specifica
    administratorilor.

*/

function startTimer(duration, time_of_start) {

  const timerEl = document.getElementById("timer");
  if(duration<0){
        timerEl.textContent = "Nelimitat";
        return;
    }
  let elapsed = Math.floor((Date.now() - time_of_start)/1000);
  let timeLeft = duration - elapsed;
  console.log(Date.now());
  
  

  const interval = setInterval(() => {
    timerEl.textContent = timerString(timeLeft >= 0 ? timeLeft : 0);

    timeLeft--;

    if (timeLeft < 0) {
      clearInterval(interval);
      submitTest();
    }
  }, 1000);
}

async function fetchData() {
    console.log('testFetch');
    let params = new URL(document.location.toString()).searchParams;
    testId = params.get("id");

    if (!testId) {
        const pathMatch = window.location.pathname.match(/\/test\/([^\/\?#]+)/);
        if (pathMatch) {
            testId = pathMatch[1];
        }
    }

    if (!testId) {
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

    console.log(testData);

    setQuestionData(testData);
    renderQuestion(testData['question-field'][currQuestion], currQuestion);
    startTimer(testData.timp_limita, new Date(testData.time_of_start.replace(" ", "T")).getTime()); // Transforma formatul primit din baza de date in unix time
}

function setQuestionData(testData){
    firstQuestionId = testData['question-field'][0].id;
    questionCount = testData['question-field'].length;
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

    
    const questionCounter = document.getElementById('question_counter');
    questionCounter.innerHTML = `
        <span>Intrebarea ${index+1} </span>
        <span class="question_score">(${question.punctaj} puncte) </span>`
    

    const div = document.createElement('div');
    div.className = 'question_field';

    container.innerHTML = `
            <div class=${contentClass}>
                <div class="question_display">
                    <button type="button"  
                            onclick="previousQuestion()"
                            ${index==0 ? `disabled` : ``}>←</button>
                    <div class="question_box">
                    <p>${text_intrebare}</p>
                    </div>
                    <button type="button" 
                            onclick="nextQuestion()"
                            ${index==questionCount-1 ? `disabled` : ``}>→</button>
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
    //console.log(imagine_intrebare);

    let index_optiune = 0;
    question['option-field'].forEach(option => {
        addOption(option, index, index_optiune, isMultiChoice, question.id);
        index_optiune++;
    });
    renderSubmitButton();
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

    const input = div.querySelector('input');
    if(raspunsuri[index_intrebare] && raspunsuri[index_intrebare].includes(option.id)){
        input.checked = true;
    }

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
        console.log(raspunsuri);
    });

}

function renderSubmitButton(){
    const container = document.getElementById("submitButton");
    if(currQuestion!=questionCount-1){
        container.innerHTML = ``;
        return;
    }
    container.innerHTML = `<button type="button" onclick="submitTest()">Finalizează</button>`;

}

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



function addPrize(prize){
    if(prize==null){
        console.log("No prize");
        return;
    }
    const prize_adress = encodeHTML(prize);
    const container = document.getElementById('prize_container');

    if(!container){
        console.log("ERROR! Nu exista containerul");
        return;
    }

    const div = document.createElement('div');
        div.className = 'prize-field';

        div.innerHTML = `
            <label>Premiul cel mare:
            <div class="premiu">
                <img src=${prize_adress} class="premiu_img" alt="prize_icon">
            </div>
            </label>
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

fetchData();
