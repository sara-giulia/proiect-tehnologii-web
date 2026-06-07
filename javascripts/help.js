// Ordinea cheilor din meniul lateral - trebuie sa corespunda sectiunilor [...] din data/help.txt
const categoriiUser  = ['cont', 'lectii', 'teste', 'gradina', 'clasament'];
const categoriiAdmin = ['general_admin', 'panou_admin', 'gestionare_lectii', 'gestionare_teste'];

let categorieActiva = categoriiUser[0]; // tab-ul deschis initial = primul din lista user
let faqData = {};                       // umplut dupa parsarea help.txt

// Parser pentru help.txt - format INI-like cu sectiuni [cheie] si campuri TITLU/ICON/Q/A
function parseFaqText(text) {
    const result = {};
    // lookahead (?=...) imparte la fiecare "[xxx]" la inceput de linie, FARA sa-l consume
    const sectiuni = text.split(/(?=^\[\w+\])/m).filter(s => s.trim());

    sectiuni.forEach(sectiune => {
        const linii = sectiune.split('\n').map(l => l.trim()).filter(l => l);
        const cheieMatch = linii[0].match(/^\[(\w+)\]$/); // prima linie trebuie sa fie [cheie]
        if (!cheieMatch) return;

        const cheie  = cheieMatch[1];
        const titlu  = (linii.find(l => l.startsWith('TITLU:')) || '').replace('TITLU:', '').trim();
        const icon   = (linii.find(l => l.startsWith('ICON:'))  || '').replace('ICON:', '').trim();

        // Q si A vin in perechi: o linie Q deschide o intrebare, urmatoarea A o inchide si o salveaza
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

// Construieste meniul lateral cu butoane per categorie. Adauga categoriile admin doar daca user-ul e admin
function buildSidebar() {
    const sidebar = document.getElementById('help-sidebar');
    let html = '';

    html += '<p class="help-sidebar-titlu">General</p>';
    categoriiUser.forEach(key => {
        const cat = faqData[key];
        // clasa "activ" pe butonul categoriei curente => evidentiat vizual in CSS
        html += `<button class="help-cat-btn${key === categorieActiva ? ' activ' : ''}" data-key="${key}">
            <span>${encodeHTML(cat.icon)}</span> ${encodeHTML(cat.titlu)}
        </button>`;
    });

    // IS_ADMIN = constanta JS injectata de help.tpl din PHP ("true"/"false" literal)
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

    // Click pe orice buton de categorie => schimba data-key in starea globala si re-randa continutul
    sidebar.querySelectorAll('.help-cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            categorieActiva = btn.dataset.key;
            // scoate clasa "activ" de pe toate butoanele si o pune doar pe cel clickat
            sidebar.querySelectorAll('.help-cat-btn').forEach(b => b.classList.remove('activ'));
            btn.classList.add('activ');
            renderContinut();
        });
    });
}

// Randeaza panoul din dreapta cu intrebarile/raspunsurile pentru categoria curenta
function renderContinut() {
    const cat      = faqData[categorieActiva];
    const isAdmin  = categoriiAdmin.includes(categorieActiva); // afiseaza badge "Admin" pentru sectiunile speciale
    const continut = document.getElementById('help-continut');

    let html = `<h2 class="help-cat-titlu">${encodeHTML(cat.icon)} ${encodeHTML(cat.titlu)}</h2>`;
    if (isAdmin) {
        html += `<p class="help-cat-subtitlu">Secțiune disponibilă doar pentru administratori <span class="help-admin-badge">Admin</span></p>`;
    } else {
        html += `<p class="help-cat-subtitlu">${cat.intrebari.length} întrebări frecvente</p>`;
    }

    cat.intrebari.forEach((item, i) => {
        const open = i === 0 ? ' open' : ''; // prima intrebare e desfasurata initial; restul sunt inchise
        html += `<div class="help-faq-item${open}">
            <div class="help-faq-q">
                <span>${encodeHTML(item.q)}</span>
                <span class="help-faq-arrow">▾</span>
            </div>
            <div class="help-faq-a">${encodeHTML(item.a)}</div>
        </div>`;
    });

    continut.innerHTML = html;

    // Click pe orice intrebare => toggle clasa "open" pe item-ul ei (CSS-ul face afisarea raspunsului)
    continut.querySelectorAll('.help-faq-q').forEach(q => {
        q.addEventListener('click', () => {
            q.closest('.help-faq-item').classList.toggle('open');
        });
    });
}

// Bootstrap: descarca help.txt, parseaza, construieste meniul si randeaza continutul implicit
fetch(`${window.APP_BASE_PATH}/data/help.txt`)
    .then(r => r.text())
    .then(text => {
        faqData = parseFaqText(text);
        buildSidebar();
        renderContinut();
    });
