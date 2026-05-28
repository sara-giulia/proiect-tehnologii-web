const faqData = {
    cont: {
        titlu: 'Cont & Profil',
        icon: '👤',
        intrebari: [
            {
                q: 'Cum îmi creez un cont în GaT?',
                a: 'Apasă linkul "Înregistrează-te" de pe pagina de login. Completează câmpurile: username (unic), adresă de email validă și parolă de minim 6 caractere. După înregistrarea cu succes ești redirecționat automat la pagina principală.'
            },
            {
                q: 'Ce condiții trebuie să îndeplinească parola?',
                a: 'Parola trebuie să aibă minim 6 caractere. Nu există restricții de caractere speciale, dar recomandăm o parolă puternică cu litere mari, mici și cifre.'
            },
            {
                q: 'Cum mă autentific în aplicație?',
                a: 'Pe pagina de login introdu username-ul sau adresa de email și parola. Apasă "Autentifică-te". Sesiunea ta este menținută prin JWT și expiră după 1 oră de inactivitate.'
            },
            {
                q: 'Cum îmi schimb parola?',
                a: 'Mergi la Contul meu → Modifică profilul → secțiunea "Schimbă parola". Introdu parola actuală, noua parolă și confirmă-o. Apasă "Salvează".'
            },
            {
                q: 'Cum îmi modific username-ul sau emailul?',
                a: 'Mergi la Contul meu → Modifică profilul. Poți schimba username-ul și emailul. Username-ul trebuie să fie unic — vei primi eroare dacă e deja folosit de altcineva.'
            },
            {
                q: 'Cum îmi schimb poza de profil?',
                a: 'Mergi la Contul meu → Modifică profilul → apasă pe cercul cu inițiala ta. Selectează o imagine de pe calculator. Sunt acceptate formatele jpg, png și webp.'
            },
            {
                q: 'Cum mă deconectez?',
                a: 'Apasă pe numele tău din meniu → Contul meu → butonul "Ieșire din cont" din josul paginii. Ești redirecționat la pagina de login.'
            },
            {
                q: 'Nu mă pot autentifica deși parola e corectă. Ce fac?',
                a: 'Verifică dacă folosești username-ul corect sau emailul. Asigură-te că nu ai Caps Lock activat. Dacă problema persistă, contactează un administrator pentru resetarea parolei.'
            }
        ]
    },
    lectii: {
        titlu: 'Lecții',
        icon: '📖',
        intrebari: [
            {
                q: 'Cum găsesc lecțiile disponibile?',
                a: 'Din meniu apasă "Lecții" sau butonul "Începe acum" de pe pagina principală. Vei vedea toate lecțiile grupate pe categorii cu filtre după dificultate.'
            },
            {
                q: 'Cum deschid o lecție?',
                a: 'Pe pagina de categorii (ex: Semănat) apasă pe cardul lecției dorite. Alternativ din pagina "Toate lecțiile" poți filtra și apăsa direct pe lecția dorită.'
            },
            {
                q: 'Ce categorii de lecții există?',
                a: 'Aplicația are 5 categorii: Semănat (3 lecții), Irigare (2 lecții), Îngrijire (2 lecții), Sol și îngrășăminte (2 lecții), Unelte (1 lecție). Total: 10 lecții.'
            },
            {
                q: 'Ce niveluri de dificultate există?',
                a: 'Fiecare lecție are un nivel: Începător, Intermediar sau Avansat. Poți filtra lecțiile după dificultate din pagina "Toate lecțiile".'
            },
            {
                q: 'Ce conține o lecție?',
                a: 'O lecție are: titlu, descriere, un banner, câmpuri de conținut (paragrafe, imagini, sfaturi practice, secțiuni cu 2 coloane), un sidebar cu cuprins și informații despre test.'
            },
            {
                q: 'Ce este sidebar-ul lecției?',
                a: 'Sidebar-ul din dreapta lecției conține: cuprinsul lecției pentru navigare rapidă și informații despre testul asociat (punctaj maxim, minim de trecere, timp limită și scorul tău dacă ai dat testul).'
            },
            {
                q: 'Pot vedea o lecție fără să fiu autentificat?',
                a: 'Nu. Trebuie să fii autentificat pentru a accesa lecțiile. Dacă nu ești logat ești redirecționat automat la pagina de login.'
            },
            {
                q: 'Ce înseamnă "moment propice"?',
                a: 'Fiecare lecție are un moment propice — perioada din an când activitatea respectivă e recomandată (ex: "Februarie - Martie" pentru semănat roșii). Apare în informațiile lecției.'
            }
        ]
    },
    teste: {
        titlu: 'Teste',
        icon: '📝',
        intrebari: [
            {
                q: 'Cum dau testul unei lecții?',
                a: 'După ce ai citit lecția, în sidebar-ul din dreapta găsești secțiunea "Test". Apasă butonul "Începe testul". Testul se deschide pe o pagină separată.'
            },
            {
                q: 'Cât timp am la dispoziție pentru un test?',
                a: 'Fiecare test are un timp limită diferit, afișat în sidebar înainte să începi. Timpul variază între 4 și 5 minute. Cronometrul pornește când deschizi testul.'
            },
            {
                q: 'Ce tipuri de întrebări sunt în teste?',
                a: 'Testele conțin întrebări cu un singur răspuns corect sau cu alegeri multiple. Numărul de puncte per întrebare e afișat lângă ea.'
            },
            {
                q: 'Care este punctajul minim de trecere?',
                a: 'Punctajul minim de trecere este 60 din 100. Dacă obții sub 60 de puncte testul e considerat nepromovat.'
            },
            {
                q: 'Ce se întâmplă dacă nu trec testul?',
                a: 'Poți reîncerca testul oricând, de câte ori vrei. Nu există limită de încercări. După repromovare primești planta în grădina ta.'
            },
            {
                q: 'Ce se întâmplă după ce trec testul?',
                a: 'Primești punctele în contul tău (vizibile în clasament) și planta asociată lecției apare în grădina ta virtuală. În sidebar-ul lecției vei vedea scorul tău.'
            },
            {
                q: 'Pot vedea răspunsurile corecte după test?',
                a: 'După finalizarea testului poți vedea rezultatul (promovat/nepromovat) și scorul obținut. Răspunsurile corecte nu sunt afișate explicit.'
            }
        ]
    },
    gradina: {
        titlu: 'Grădina mea',
        icon: '🌱',
        intrebari: [
            {
                q: 'Ce este grădina mea virtuală?',
                a: 'Grădina virtuală este colecția ta personală de plante câștigate prin promovarea testelor. Fiecare lecție are o plantă asociată ca premiu.'
            },
            {
                q: 'Cum obțin o plantă nouă?',
                a: 'Treci testul unei lecții cu minim 60 de puncte. Planta asociată lecției apare automat în grădina ta. Nu poți obține aceeași plantă de două ori.'
            },
            {
                q: 'Ce înseamnă plantele estompate din grădină?',
                a: 'Plantele gri/estompate sunt cele pe care nu le-ai câștigat încă. Reprezintă lecțiile al căror test nu l-ai trecut. Completează lecția și testul pentru a le debloca.'
            },
            {
                q: 'Câte plante pot colecta?',
                a: 'Maxim 10 plante — câte una per lecție. Poți vedea progresul tău și câte plante mai ai de colectat direct în pagina grădinii.'
            },
            {
                q: 'Pot pierde o plantă deja câștigată?',
                a: 'Nu. Odată câștigată, o plantă rămâne permanent în grădina ta indiferent de ce se întâmplă cu contul.'
            },
            {
                q: 'Pot da click pe o plantă?',
                a: 'Da. Apăsând pe o plantă din grădină ești redirecționat la lecția asociată, unde poți reciti conținutul.'
            }
        ]
    },
    clasament: {
        titlu: 'Clasament',
        icon: '🏆',
        intrebari: [
            {
                q: 'Cum funcționează clasamentul?',
                a: 'Clasamentul afișează toți utilizatorii ordonați după punctajul total. Punctele se acumulează din testele promovate. Primii 3 au medalii de aur, argint și bronz.'
            },
            {
                q: 'Cum acumulez puncte?',
                a: 'Dai teste și le treci. Scorul obținut la fiecare test se adaugă la totalul tău din clasament. Cu cât scorul e mai mare cu atât urci în clasament.'
            },
            {
                q: 'Pot descărca clasamentul?',
                a: 'Da. Pe pagina Clasament există butoanele "Export CSV" și "Export JSON". CSV se deschide în Excel, JSON e util pentru prelucrare programatică.'
            },
            {
                q: 'Ce este feed-ul RSS al clasamentului?',
                a: 'Butonul "Abonare RSS" oferă un feed XML cu top utilizatori. Îl poți adăuga într-un RSS reader (Feedly, browser Firefox) pentru a urmări clasamentul.'
            },
            {
                q: 'Se actualizează clasamentul în timp real?',
                a: 'Da. De fiecare dată când cineva promovează un test, punctele și poziția se actualizează imediat.'
            }
        ]
    },
    creare_lectii: {
        titlu: 'Creare lecții',
        icon: '✏️',
        intrebari: [
            {
                q: 'Cum creez o lecție nouă?',
                a: 'Din meniu mergi la Drafturi → butonul "Lecție nouă" sau direct la /create-lesson. Completează titlul, descrierea, categoria și dificultatea. Adaugă câmpuri de conținut și salvează.'
            },
            {
                q: 'Ce tipuri de câmpuri pot adăuga la o lecție?',
                a: 'Poți adăuga 4 tipuri de câmpuri: 1) Paragraf text, 2) Imagine, 3) Sfat practic (cu fundal verde), 4) Secțiune cu 2 coloane (combinații text+text, text+imagine, imagine+imagine).'
            },
            {
                q: 'Cum funcționează secțiunea cu 2 coloane?',
                a: 'La adăugarea unei secțiuni cu 2 coloane alegi tipul fiecărei coloane (text sau imagine) din dropdown. Conținutul apare în preview în timp real.'
            },
            {
                q: 'Ce este preview-ul din editorul de lecții?',
                a: 'Jumătatea dreaptă a editorului afișează în timp real cum va arăta lecția pentru utilizatori pe măsură ce completezi câmpurile. Se actualizează la fiecare modificare.'
            },
            {
                q: 'Pot salva o lecție ca draft?',
                a: 'Da. La salvare alege statusul "Draft" pentru a o salva fără a o publica. Draft-urile sunt vizibile doar pentru administratori în pagina Drafturi.'
            },
            {
                q: 'Cum editez o lecție deja publicată?',
                a: 'Din pagina Drafturi găsești atât lecțiile publicate cât și draft-urile. Apasă pe titlul lecției pentru a o edita. Poți modifica orice câmp și resalva.'
            },
            {
                q: 'Pot adăuga o imagine banner lecției?',
                a: 'Da. În formularul de creare/editare există un câmp pentru imagine banner care apare în partea de sus a lecției și ca poză card în lista de lecții.'
            },
            {
                q: 'Cum se generează slug-ul lecției?',
                a: 'Slug-ul se generează automat din titlul lecției la salvare (diacriticele sunt înlocuite, spațiile devin cratime). Ex: "Cum să semeni roșii" → "cum-sa-semeni-rosii".'
            }
        ]
    },
    drafturi: {
        titlu: 'Drafturi',
        icon: '📄',
        intrebari: [
            {
                q: 'Unde găsesc toate draft-urile?',
                a: 'În meniu apasă pe numele tău → "Drafturi". Vei vedea toate lecțiile cu statusul "Draft" pe care le-ai creat tu sau alți administratori.'
            },
            {
                q: 'Cum public un draft?',
                a: 'Deschide lecția din pagina Drafturi, schimbă câmpul "Status" din "Draft" în "Publicată" și apasă "Salvează". Lecția apare imediat pentru toți utilizatorii.'
            },
            {
                q: 'Pot șterge o lecție?',
                a: 'Da, din panoul de administrare → secțiunea Lecții poți șterge orice lecție. Atenție: ștergerea e permanentă și șterge și testul asociat.'
            },
            {
                q: 'Cine poate vedea draft-urile?',
                a: 'Doar administratorii. Utilizatorii normali nu văd lecțiile cu statusul "Draft" în nicio pagină a aplicației.'
            }
        ]
    },
    panou_admin: {
        titlu: 'Panou admin',
        icon: '⚙️',
        intrebari: [
            {
                q: 'Cum accesez panoul de administrare?',
                a: 'Din Contul meu → "Panou de administrare" sau direct la /admin-panel.'
            },
            {
                q: 'Ce pot face din panoul de administrare?',
                a: 'Poți gestiona utilizatorii (ban/unban), poți vedea și modifica administratorii, poți șterge lecții și poți vedea statistici generale.'
            },
            {
                q: 'Cum ban-ez un utilizator?',
                a: 'Panoul admin → secțiunea Utilizatori → găsești userul în listă → apasă "Ban". Utilizatorul banat nu mai poate accesa aplicația.'
            },
            {
                q: 'Cum deblochez un utilizator banat?',
                a: 'Panoul admin → secțiunea Utilizatori Banați → găsești userul → apasă "Unban". Utilizatorul își recapătă accesul imediat.'
            },
            {
                q: 'Cum promovez un utilizator la rang de admin?',
                a: 'Panoul admin → secțiunea Administratori → găsești utilizatorul normal și îl promovezi. Poți seta permisiunile: manage users, manage content, manage admins.'
            },
            {
                q: 'Ce înseamnă rank-ul administratorului?',
                a: 'Rank 1 = admin normal (poate gestiona conținut și useri conform permisiunilor). Rank 2 = super admin (are toate permisiunile, nu poate fi retrogradat de alți admini).'
            },
            {
                q: 'Cum șterg o lecție?',
                a: 'Panoul admin → secțiunea Lecții → găsești lecția → apasă "Șterge". Atenție: se șterg și testul, întrebările și opțiunile asociate. Acțiunea e ireversibilă.'
            },
            {
                q: 'Pot modifica rankul unui alt super admin?',
                a: 'Nu. Super adminii (rank 2) nu pot fi modificați sau șterși de către alți administratori. Doar un alt super admin poate face asta.'
            }
        ]
    }
};

const categoriiUser  = ['cont', 'lectii', 'teste', 'gradina', 'clasament'];
const categoriiAdmin = ['creare_lectii', 'drafturi', 'panou_admin'];

let categorieActiva = categoriiUser[0];

function buildSidebar() {
    const sidebar = document.getElementById('help-sidebar');
    let html = '';

    html += '<p class="help-sidebar-titlu">General</p>';
    categoriiUser.forEach(key => {
        const cat = faqData[key];
        html += `<button class="help-cat-btn${key === categorieActiva ? ' activ' : ''}" data-key="${key}">
            <span>${cat.icon}</span> ${cat.titlu}
        </button>`;
    });

    if (IS_ADMIN) {
        html += '<p class="help-sidebar-titlu">Administrare</p>';
        categoriiAdmin.forEach(key => {
            const cat = faqData[key];
            html += `<button class="help-cat-btn admin-btn${key === categorieActiva ? ' activ' : ''}" data-key="${key}">
                <span>${cat.icon}</span> ${cat.titlu}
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
    const cat       = faqData[categorieActiva];
    const isAdmin   = categoriiAdmin.includes(categorieActiva);
    const continut  = document.getElementById('help-continut');

    let html = `<h2 class="help-cat-titlu">${cat.icon} ${cat.titlu}</h2>`;
    if (isAdmin) {
        html += `<p class="help-cat-subtitlu">Secțiune disponibilă doar pentru administratori <span class="help-admin-badge">Admin</span></p>`;
    } else {
        html += `<p class="help-cat-subtitlu">${cat.intrebari.length} întrebări frecvente</p>`;
    }

    cat.intrebari.forEach((item, i) => {
        const open = i === 0 ? ' open' : '';
        html += `<div class="help-faq-item${open}">
            <div class="help-faq-q">
                <span>${item.q}</span>
                <span class="help-faq-arrow">▾</span>
            </div>
            <div class="help-faq-a">${item.a}</div>
        </div>`;
    });

    continut.innerHTML = html;

    continut.querySelectorAll('.help-faq-q').forEach(q => {
        q.addEventListener('click', () => {
            q.closest('.help-faq-item').classList.toggle('open');
        });
    });
}

buildSidebar();
renderContinut();
