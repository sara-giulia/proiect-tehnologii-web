const categoriiUser  = ['cont', 'lectii', 'teste', 'gradina', 'clasament'];
const categoriiAdmin = ['general_admin', 'panou_admin', 'gestionare_lectii', 'gestionare_teste'];

let categorieActiva = categoriiUser[0];
let faqData = {};

function parseFaqText(text) {
    const result = {};
    const sectiuni = text.split(/(?=^\[\w+\])/m).filter(s => s.trim());

    sectiuni.forEach(sectiune => {
        const linii = sectiune.split('\n').map(l => l.trim()).filter(l => l);
        const cheieMatch = linii[0].match(/^\[(\w+)\]$/);
        if (!cheieMatch) return;

        const cheie  = cheieMatch[1];
        const titlu  = (linii.find(l => l.startsWith('TITLU:')) || '').replace('TITLU:', '').trim();
        const icon   = (linii.find(l => l.startsWith('ICON:'))  || '').replace('ICON:', '').trim();

        const intrebari = [];
        let intrebareaCurenta = null;
        linii.forEach(linie => {
            if (linie.startsWith('Q:')) {
                intrebareaCurenta = { q: linie.slice(2).trim(), a: '' };
            } else if (linie.startsWith('A:') && intrebareaCurenta) {
                intrebareaCurenta.a = linie.slice(2).trim();
                intrebari.push(intrebareaCurenta);
                intrebareaCurenta = null;
            }
        });

        result[cheie] = { titlu, icon, intrebari };
    });

    return result;
}

function buildSidebar() {
    const sidebar = document.getElementById('help-sidebar');
    let html = '';

    html += '<p class="help-sidebar-titlu">General</p>';
    categoriiUser.forEach(key => {
        const cat = faqData[key];
        html += `<button class="help-cat-btn${key === categorieActiva ? ' activ' : ''}" data-key="${key}">
            <span>${encodeHTML(cat.icon)}</span> ${encodeHTML(cat.titlu)}
        </button>`;
    });

    if (IS_ADMIN) {
        html += '<p class="help-sidebar-titlu">Administrare</p>';
        categoriiAdmin.forEach(key => {
            const cat = faqData[key];
            html += `<button class="help-cat-btn admin-btn${key === categorieActiva ? ' activ' : ''}" data-key="${key}">
                <span>${encodeHTML(cat.icon)}</span> ${encodeHTML(cat.titlu)}
            </button>`;
        });
    }

    sidebar.innerHTML = html;

    sidebar.querySelectorAll('.help-cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            categorieActiva = btn.dataset.key;
            sidebar.querySelectorAll('.help-cat-btn').forEach(b => b.classList.remove('activ'));
            btn.classList.add('activ');
            renderContinut();
        });
    });
}

function renderContinut() {
    const cat      = faqData[categorieActiva];
    const isAdmin  = categoriiAdmin.includes(categorieActiva);
    const continut = document.getElementById('help-continut');

    let html = `<h2 class="help-cat-titlu">${encodeHTML(cat.icon)} ${encodeHTML(cat.titlu)}</h2>`;
    if (isAdmin) {
        html += `<p class="help-cat-subtitlu">Secțiune disponibilă doar pentru administratori <span class="help-admin-badge">Admin</span></p>`;
    } else {
        html += `<p class="help-cat-subtitlu">${cat.intrebari.length} întrebări frecvente</p>`;
    }

    cat.intrebari.forEach((item, i) => {
        const open = i === 0 ? ' open' : '';
        html += `<div class="help-faq-item${open}">
            <div class="help-faq-q">
                <span>${encodeHTML(item.q)}</span>
                <span class="help-faq-arrow">▾</span>
            </div>
            <div class="help-faq-a">${encodeHTML(item.a)}</div>
        </div>`;
    });

    continut.innerHTML = html;

    continut.querySelectorAll('.help-faq-q').forEach(q => {
        q.addEventListener('click', () => {
            q.closest('.help-faq-item').classList.toggle('open');
        });
    });
}

fetch(`${window.APP_BASE_PATH}/data/help.txt`)
    .then(r => r.text())
    .then(text => {
        faqData = parseFaqText(text);
        buildSidebar();
        renderContinut();
    });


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
