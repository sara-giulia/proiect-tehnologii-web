const base_path = window.location.pathname.split('/').slice(0, 2).join('/');  //Ia locatia curenta, o desparte la /, pastreaza doar primele doua cuvinte, si le uneste cu /
//Primul element va fi gol deoarece il ia ca fiind /, care este eliminat.
const apiPath = base_path + "/api/"

async function fetchData() {

    let params = new URL(document.location.toString()).searchParams;

    let testId = params.get("id");

    let testResponse = await fetch(apiPath + "sendData.php?action=startTest&id=" + testId);
    if(!testResponse.ok){
        return;
    }
    let testData = await testResponse.json();

    console.log(testData);

    renderPage(testData);
    
}

function renderPage(testData){
    const container = document.getElementById('test-container');
    const question_field = document.getElementById('question-field');
}

fetchData();