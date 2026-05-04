const base_path = window.location.pathname.split('/').slice(0, 2).join('/');  //Ia locatia curenta, o desparte la /, pastreaza doar primele doua cuvinte, si le uneste cu /
//Primul element va fi gol deoarece il ia ca fiind /, care este eliminat.
const apiPath = base_path + "/api/"

async function fetchData() {
    console.log('testFetch');
    let params = new URL(document.location.toString()).searchParams;

    let testId = params.get("id");

    let testResponse = await fetch(apiPath + "sendData.php?action=startTest&id=" + testId);
    if(!testResponse.ok){
        console.error(testResponse.status);
        console.error(testResponse.statusText);
        return;
    }
    let testData = await testResponse.json();

    console.log(testData);

    renderPage(testData);
    
}

function renderPage(testData){
    console.log('test');
    console.log(testData['question-field']);
    console.log(testData['question-field'][0].id_test);
    addPrize(testData.premiu);
    let index = 0;
    testData['question-field'].forEach(question => {
        addQuestion(question, index);
        index++;
    });
}

function addQuestion(question, index){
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

    const div = document.createElement('div');
    div.className = 'question_field';

    if(imagine_intrebare!=null){
    div.innerHTML = `
            <p>Intrebarea ${index+1}:</p>
            <div class="question_content">
                <div class = "imagine_intrebare_container">
                    <img src=${imagine_intrebare} class="imagine_intrebare" alt="prize_icon">
                </div>
                <p>${text_intrebare}</p>
                <div class = "option_container" id = "option_field_${index}"></div>
            </div>
            </label>
            `;
    }
    else{
        div.innerHTML = `
        <p>Intrebarea ${index+1}:</p>
        <div class="question_content">
            <p>${text_intrebare}</p>
            <div class = "option_container" id = "option_field_${index}"></div>
        </div>
        </label>
        `;
    }
    container.appendChild(div);

    let index_optiune = 0;
    question['option-field'].forEach(option => {
        addOption(option, index, index_optiune, isMultiChoice);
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
    div.className = "option_field";

    if(isMultiChoice==1){
    div.innerHTML = `
        <label class = "option_field_label">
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
        <label class = "option_field_label">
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