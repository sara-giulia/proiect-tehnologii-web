SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM comentarii;
DELETE FROM progres;
DELETE FROM optiuni_intrebare;
DELETE FROM intrebare;
DELETE FROM teste;
DELETE FROM campuri_lectie;
DELETE FROM categorii;
DELETE FROM lectii;
DELETE FROM admin;
DELETE FROM utilizatori_normali;
DELETE FROM utilizatori;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO categorii (id, nume, descriere, imagine, imagine_banner, slug) VALUES
(1, 'Semănat', 'Totul despre semințe și răsaduri', 'images/index/semanat.png', 'images/categorii/semanat.jpg', 'semanat'),
(2, 'Irigare', 'Tehnici pentru udarea corectă', 'images/index/irigare.png', 'images/categorii/irigat.jpg', 'irigare'),
(3, 'Îngrijire', 'Tăiere, tutorare și protecție', 'images/index/ingrijire.png', 'images/categorii/ingrijire.pnh', 'ingrijire'),
(4, 'Sol și îngrășăminte', 'Tipuri de sol și nutrienți', 'images/index/sol.png', 'images/categorii/sol.jpg', 'sol-si-ingrasaminte'),
(5, 'Unelte', 'Uneltele esențiale pentru grădinărit', 'images/index/unelte.png', 'images/categorii/unelte.png', 'unelte');

INSERT INTO utilizatori (id, username, parola, email, poza_profil, status_cont) VALUES
(1, 'admin', '$2y$10$NYpnJrUSiUXacKg7sTI6Nek55y/tYghwj3cS2RUzHHcoI9mYSSS8.', 'admin@gmail.com', NULL, 'Activ'),
(2, 'ion_popescu', '$2y$10$wZw1LsaI6i1DDD/AaZ0jDedkYkeyLtZ28UVIuYnKIasJJcCWQURa.', 'ion@gmail.com', NULL, 'Activ'),
(3, 'maria_ionescu', '$2y$10$T/7fXVrwz5K5QuKpJ/ENFOjxPZ4CR2/TiP03T3MlNCFw6EyoP6cRW', 'maria@gmail.com', NULL, 'Activ'),
(4, 'andrei_popa', '$2y$10$rxmGz/gtKIbxcUfcJuRqvOlFXQMLKjKdJFa2YsAsQNeAl7d951XQq', 'andrei@gmail.com', NULL, 'Activ'),
(5, 'elena_dumitrescu', '$2y$10$9xUZuG3u3lf7w9fz1xIF7.qGGUfHuchK/CUMHpmDPDMTJ8efCUPda', 'elena@gmail.com', NULL, 'Activ'),
(6, 'mihai_constantin', '$2y$10$1wSv3Oh7qasQN1ta8dnu/uBPpHJwgq9r9YDtfv3olwkETcajlobbK', 'mihai@gmail.com', NULL, 'Activ'),
(7, 'admin2', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'admin2@gmail.com', NULL, 'Activ'),
(8, 'admin3', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'admin3@gmail.com', NULL, 'Activ'),
(9, 'ana_marin', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'ana.marin@gmail.com', NULL, 'Banned'),
(10, 'vlad_ionescu', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'vlad.ionescu@gmail.com', NULL, 'Banned'),
(11, 'irina_stoica', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'irina.stoica@gmail.com', NULL, 'Banned'),
(12, 'radu_dobre', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'radu.dobre@gmail.com', NULL, 'Banned'),
(13, 'cristina_neagu', '$2y$10$MHTFd3AI9l6qqsZqYlETROq9oZhifBxgoktgNLdCD4FlvOFvfE8w6', 'cristina.neagu@gmail.com', NULL, 'Banned');

INSERT INTO admin (id_utilizator, rank) VALUES
(1, 3),
(7, 2),
(8, 1);

INSERT INTO utilizatori_normali (id_utilizator, puncte) VALUES
(2, 85),
(3, 120),
(4, 45),
(5, 200),
(6, 30),
(9, 10),
(10, 0),
(11, 25),
(12, 5),
(13, 15);

INSERT INTO lectii (id, titlu, descriere, dificultate, id_categorie, id_autor, moment_propice, status, imagine_banner, slug) VALUES
-- Semănat
(1, 'Cum să semeni roșii', 'Ghid complet pentru semănatul roșiilor de la sămânță până la răsad', 'Începător', 1, 1, 'Februarie - Martie', 'publicata', 'images/lectii/banner_rosii.jpg', 'cum-sa-semeni-rosii'),
(2, 'Semănatul ardeilor', 'Tehnici pentru obținerea răsadurilor de ardei sănătoși', 'Intermediar', 1, 1, 'Ianuarie - Februarie', 'publicata', 'images/lectii/banner_ardei.jpg', 'semanat-ardei'),
(3, 'Semănatul castraveților', 'Tot ce trebuie să știi despre semănatul castraveților', 'Începător', 1, 1, 'Aprilie - Mai', 'publicata', 'images/lectii/banner_castraveti.jpg', 'semanat-castraveti'),
-- Irigare
(4, 'Irigarea prin picurare', 'Sistem eficient de irigare pentru grădina de legume', 'Intermediar', 2, 1, 'Tot sezonul', 'publicata', 'images/lectii/banner_picurare.jpg', 'irigare-prin-picurare'),
(5, 'Udarea corectă a roșiilor', 'Cât și când să uzi roșiile pentru rezultate optime', 'Începător', 2, 1, 'Iunie - August', 'publicata', 'images/lectii/banner_udat_rosii.jpg', 'udarea-corecta-a-rosiilor'),
-- Ingrijire
(6, 'Copilitul roșiilor', 'Tehnica de îndepărtare a lăstarilor pentru producție mai bună', 'Intermediar', 3, 1, 'Mai - Iulie', 'publicata', 'images/lectii/banner_copilit.jpg', 'copilitul-rosiilor'),
(7, 'Tutorarea plantelor', 'Cum să susții plantele pentru o creștere sănătoasă', 'Începător', 3, 1, 'Mai - Iunie', 'publicata', 'images/lectii/banner_tutorare.jpg', 'tutorarea-plantelor'),
-- Sol
(8, 'Pregătirea solului pentru grădină', 'Cum să pregătești solul pentru un sezon de succes', 'Începător', 4, 1, 'Martie - Aprilie', 'publicata', 'images/lectii/banner_sol.jpg', 'pregatirea-solului'),
(9, 'Compostarea acasă', 'Fă-ți propriul compost din resturi organice', 'Intermediar', 4, 1, 'Tot anul', 'publicata', 'images/lectii/banner_compost.jpg', 'compostarea-acasa'),
-- Unelte
(10, 'Unelte esențiale pentru grădinărit', 'Ce unelte ai nevoie pentru o grădină productivă', 'Începător', 5, 1, 'Oricând', 'publicata', 'images/lectii/banner_unelte.jpg', 'unelte-esentiale'),
(11, 'Cositul corect al ierbii', 'Tehnici pentru cosirea eficientă și sigură a ierbii din grădină', 'Intermediar', 3, 7, 'Aprilie - Octombrie', 'publicata', 'images/lectii/ascutire_coasa_thumbnail.jpg', 'cositul-corect-al-ierbii'),
(12, 'Planificarea întreținerii gazonului', 'Draft despre lucrările sezoniere pentru un gazon sănătos', 'Începător', 3, 7, 'Primăvara - Toamna', 'draft', 'images/lectii/ascutire_coasa_thumbnail.jpg', 'planificarea-intretinerii-gazonului');

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(1, 'Roșiile sunt una dintre cele mai populare legume din grădinile românești. Semănatul timpuriu, în răsadniță, este esențial pentru obținerea unor plante viguroase și productive. Perioada optimă de semănat este februarie-martie pentru a obține răsaduri gata de plantat în mai.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(1, '{"tip_stanga":"text","tip_dreapta":"imagine","text_stanga":"Pregătește un amestec de pământ de grădină, turbă și nisip în proporții egale. Umple ghivece mici sau tăvițe de semănat și udă bine înainte de semănat. Pune 2-3 semințe la adâncimea de 0.5-1 cm în fiecare ghiveci.","text_dreapta":"","img_stanga":"","img_dreapta":"images/lectii/rosii_seminte.jpg"}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(1, 'Înmoaie semințele în apă caldă timp de 2-3 ore înainte de semănat pentru a grăbi germinația. Temperatura optimă pentru germinare este de 20-25°C.', 3, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(1, 'Germinarea are loc în 7-14 zile. Când răsadurile au 2-3 frunze adevărate, rărește-le lăsând cel mai viguros răsad per ghiveci. Transplantarea în grădină se face după ce pericolul de îngheț a trecut.', 4, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(1, 'images/lectii/rasad_rosii.jpg', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(2, 'Ardeii necesită o perioadă mai lungă de vegetație față de roșii, de aceea semănatul se face mai devreme, în ianuarie-februarie. Această legumă pretențioasă are nevoie de multă căldură și lumină pentru a se dezvolta optim.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(2, 'images/lectii/ardei_seminte.jpg', 2, 2);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(2, 'Semănatul se face la adâncimea de 0.5 cm în substrat umed. Acoperă tăvițele cu folie transparentă pentru a menține umiditatea și temperatura ridicată necesară germinării.', 3, 1);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(2, 'Ardeii germinează mai greu decât roșiile. Menține temperatura substratului la minimum 25°C folosind un covoraș termic sau plasând tăvițele deasupra unui radiator. Germinarea durează 14-21 de zile.', 4, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(2, '{"tip_stanga":"imagine","tip_dreapta":"text","text_stanga":"","text_dreapta":"Repică răsadurile când au 4-5 frunze în ghivece individuale de 10 cm. Ține răsadurile la lumină puternică pentru a evita filarea. Înainte de plantare în grădină, călește răsadurile timp de 1-2 săptămâni scoțându-le afară câteva ore pe zi.","img_stanga":"images/lectii/rasad_ardei.jpg","img_dreapta":""}', 5, 4);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(3, 'Castraveții sunt plante termofile care nu tolerează înghețul. Se seamănă direct în grădină sau în ghivece pentru a fi transplantați după pericolul de îngheț. Sunt plante cu creștere rapidă care pot produce fructe în 50-60 de zile de la semănat.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(3, '{"tip_stanga":"imagine","tip_dreapta":"imagine","text_stanga":"","text_dreapta":"","img_stanga":"images/lectii/castraveti_seminte.jpg","img_dreapta":"images/lectii/castraveti_planta.jpg"}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(3, 'Semănatul direct în grădină se face când temperatura solului depășește 15°C. Seamănă 2-3 semințe per cuib la distanța de 50-60 cm între cuiburi. Lasă cel mai viguros răsad per cuib.', 3, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(3, 'Germinarea are loc rapid, în 5-7 zile la temperaturi de 20-25°C. Castraveții au nevoie de suport pentru a crește vertical, ceea ce economisește spațiu și îmbunătățește circulația aerului.', 4, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(3, 'images/lectii/castraveti_recolta.jpg', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(4, 'Irigarea prin picurare este cea mai eficientă metodă de udare a grădinii, economisind până la 70% din apă față de irigarea tradițională. Apa ajunge direct la rădăcini, reducând evaporarea și umezirea frunzelor.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(4, 'images/lectii/sistem_picurare.jpg', 2, 2);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(4, '{"tip_stanga":"text","tip_dreapta":"text","text_stanga":"Componentele sistemului:\\n- Tub principal din PE\\n- Picurători reglabili\\n- Conectori și fitinguri\\n- Filtru de apă\\n- Programator automat","text_dreapta":"Avantajele sistemului:\\n- Economie de apă 70%\\n- Reducerea bolilor foliare\\n- Udare uniformă\\n- Automatizare completă\\n- Creștere mai bună","img_stanga":"","img_dreapta":""}', 3, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(4, 'Instalează filtru de apă la intrarea în sistem pentru a preveni înfundarea picurătorilor. Verifică periodic presiunea apei și curăță filtrele lunar. Programează irigarea dimineața devreme pentru rezultate optime.', 4, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(4, 'O irigare de 30-45 minute zilnic este suficientă în perioadele calde. Toamna, înainte de primele înghețuri, golește complet sistemul pentru a preveni deteriorarea tuburilor.', 5, 1);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(5, 'Roșiile au nevoie de udare regulată și constantă. Udarea neregulată duce la crăparea fructelor și la putregaiul apical, o problemă frecventă cauzată de deficiența de calciu din cauza udării inconsistente.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(5, '{"tip_stanga":"imagine","tip_dreapta":"text","text_stanga":"","text_dreapta":"Semne că roșiile au nevoie de apă:\\n• Frunzele se ofilesc dimineața\\n• Solul este uscat la 5 cm adâncime\\n• Fructele se dezvoltă lent\\n• Marginile frunzelor se îngălbenesc","img_stanga":"images/lectii/udat_rosii.jpg","img_dreapta":""}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(5, 'Udă roșiile la baza plantei, evitând umezirea frunzelor. Udarea pe frunze favorizează apariția bolilor fungice precum mana și alternarioza. Folosește mulci pentru a menține umiditatea solului.', 3, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(5, 'Frecvența udării depinde de temperatură și tipul solului. În general, udează de 2-3 ori pe săptămână cu 2-3 litri per plantă în zilele calde. Pe caniculă poate fi necesar să uzi zilnic.', 4, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(5, 'images/lectii/rosii_sanatoase.jpg', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(6, 'Copilitul este operațiunea de îndepărtare a lăstarilor (copili) care cresc în axila frunzelor. Această tehnică direcționează energia plantei spre formarea fructelor în loc să o risipească pe creșterea vegetativă excesivă.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(6, 'images/lectii/copilit_rosii.jpg', 2, 2);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(6, '{"tip_stanga":"text","tip_dreapta":"imagine","text_stanga":"Cum identifici copilii:\\nCopilul apare în unghiul format între tulpina principală și o frunză. La început este mic și verde, crescând rapid dacă nu este îndepărtat la timp. Un copil neîndepărtat poate deveni o tulpină secundară la fel de viguroasă ca cea principală.","text_dreapta":"","img_stanga":"","img_dreapta":"images/lectii/copil_rosie.jpg"}', 3, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(6, 'Copilește roșiile dimineața pe timp uscat pentru a permite cicatrizarea rapidă a rănilor. Folosește mâinile curate sau foarfece dezinfectat. Îndepărtează copilii când au 2-5 cm lungime.', 4, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(6, 'Roșiile determinate (cu creștere limitată) nu necesită copilit. Roșiile nedeterminate (cu creștere continuă) beneficiază enorm de pe urma copilitului regulat, efectuat săptămânal în sezon.', 5, 1);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(7, 'Tutorarea plantelor este esențială pentru plantele înalte precum roșiile, ardeii și castraveții. Suportul previne ruperea ramurilor sub greutatea fructelor și îmbunătățește circulația aerului în jurul plantei.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(7, '{"tip_stanga":"imagine","tip_dreapta":"imagine","text_stanga":"","text_dreapta":"","img_stanga":"images/lectii/tutore_lemn.jpg","img_dreapta":"images/lectii/tutore_metal.jpg"}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(7, 'Folosește tutori din lemn, bambus sau metal de minimum 1.5 m înălțime pentru roșii. Fixează planta cu sfori moi sau cleme speciale pentru a nu răni tulpina. Instalează tutorii la plantare pentru a evita deteriorarea rădăcinilor.', 3, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(7, 'Leagă planta la fiecare 20-30 cm pe măsură ce crește. Nu strânge prea tare sfoara pentru a nu strangula tulpina. Pentru castraveți și fasole, poți folosi și plase sau spaliere.', 4, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(7, 'images/lectii/tutorare_rezultat.jpg', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(8, 'Un sol bine pregătit este fundația unei grădini productive. Pregătirea corectă îmbunătățește drenajul, aerisirea și disponibilitatea nutrienților pentru plante.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(8, 'images/lectii/pregatire_sol.jpg', 2, 2);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(8, '{"tip_stanga":"text","tip_dreapta":"text","text_stanga":"Tipuri de sol:\\n• Sol nisipos - drenaj bun, sărac în nutrienți\\n• Sol argilos - reține apa, greu de lucrat\\n• Sol lutos - ideal pentru grădină\\n• Sol calcaros - pH ridicat","text_dreapta":"Amendamente recomandate:\\n• Compost - îmbunătățește structura\\n• Gunoi de grajd - adaugă nutrienți\\n• Var - crește pH-ul\\n• Sulf - scade pH-ul\\n• Nisip - îmbunătățește drenajul","img_stanga":"","img_dreapta":""}', 3, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(8, 'Testează pH-ul solului înainte de plantare. Majoritatea legumelor preferă un pH de 6.0-7.0. Sapa solul la adâncimea de 30-40 cm toamna sau primăvara și incorporează compost.', 4, 3);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(8, 'Evită să lucrezi solul când este ud pentru a nu-i distruge structura. Un test simplu: strânge un pumn de pământ — dacă se fărâmițează ușor, este pregătit pentru lucru.', 5, 1);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(9, 'Compostul este cel mai bun amendament natural pentru sol. Îl poți face acasă din resturi de bucătărie și grădină, transformând deșeurile organice într-un îngrășământ valoros complet gratuit.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(9, '{"tip_stanga":"imagine","tip_dreapta":"text","text_stanga":"","text_dreapta":"Ce poți pune în compost:\\n✓ Coji de legume și fructe\\n✓ Resturi de cafea și ceai\\n✓ Iarbă proaspăt cosită\\n✓ Frunze uscate\\n✓ Carton și hârtie\\n✓ Resturi de plante\\n\\nCe NU se pune:\\n✗ Carne și produse lactate\\n✗ Plante bolnave\\n✗ Uleiuri","img_stanga":"images/lectii/compost_gramada.jpg","img_dreapta":""}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(9, 'Alternează straturi de materiale verzi (resturi de legume, iarbă proaspătă) cu straturi de materiale brune (frunze uscate, carton). Raportul ideal este 1:3 verde/brun. Întoarce compostul la fiecare 2-3 săptămâni.', 3, 3);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(9, 'images/lectii/compost_gata.jpg', 4, 2);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(9, 'Grămada de compost trebuie menținută umedă ca un burete stors. Compostul este gata în 3-6 luni când are culoare închisă, miros de pământ de pădure și textură uniformă.', 5, 1);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(10, 'Uneltele potrivite fac grădinăritul mai eficient și mai plăcut. Nu ai nevoie de multe unelte, ci de cele potrivite pentru nevoile tale. Investește în calitate și vor dura zeci de ani.', 1, 1);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(10, '{"tip_stanga":"imagine","tip_dreapta":"imagine","text_stanga":"","text_dreapta":"","img_stanga":"images/lectii/unelte_mici.jpg","img_dreapta":"images/lectii/unelte_mari.jpg"}', 2, 4);
 
INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(10, '{"tip_stanga":"text","tip_dreapta":"text","text_stanga":"Unelte de bază:\\n• Sapă - plivit și afânat\\n• Greblă - nivelare și adunare\\n• Furcă - săpat și aerisit\\n• Stropitoare - udat manual","text_dreapta":"Unelte de precizie:\\n• Foarfece de grădină - tăiat\\n• Transplantator - plantat\\n• Cultivator manual - plivit\\n• Mănuși - protecție","img_stanga":"","img_dreapta":""}', 3, 4);
 
INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(10, 'Investește în unelte de calitate cu mânere ergonomice. Spală și usucă uneltele după fiecare utilizare pentru a preveni rugina. Unge piesele metalice cu ulei mineral o dată pe sezon.', 4, 3);
 
INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(10, 'images/lectii/depozitare_unelte.jpg', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(11, 'Cositul regulat menține iarba densă, reduce buruienile și ajută gazonul să se regenereze uniform. În grădinile mici se poate folosi coasa sau o mașină de tuns iarba, dar principiul rămâne același: se taie treptat, fără a scurta excesiv firul de iarbă.', 1, 1);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(11, '{"tip_stanga":"imagine","tip_dreapta":"text","text_stanga":"","text_dreapta":"Înainte de cosit, verifică zona și îndepărtează pietrele, crengile sau obiectele care pot deteriora lama. Lucrează dimineața târziu sau seara, când iarba nu mai este udă, iar temperatura este mai blândă.","img_stanga":"images/lectii/ascutire_coasa_thumbnail.jpg","img_dreapta":""}', 2, 4);

INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES
(11, 'Nu tăia mai mult de o treime din înălțimea ierbii într-o singură sesiune. O tundere prea agresivă slăbește rădăcinile și lasă solul expus la uscare.', 3, 3);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(11, '{"tip_stanga":"text","tip_dreapta":"imagine","text_stanga":"Pentru cosirea manuală, lama trebuie să fie bine ascuțită. O lamă tocită rupe iarba, solicită mai mult utilizatorul și lasă un aspect neuniform. După lucru, curăță unealta și depoziteaz-o într-un loc uscat.","text_dreapta":"","img_stanga":"","img_dreapta":"images/lectii/iamgine_ascutire.jpg"}', 4, 4);

INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES
(11, 'images/lectii/imagine_ascutire_2.webp', 5, 2);

INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES
(12, 'Acest draft urmărește organizarea lucrărilor de întreținere a gazonului pe sezoane: aerare, fertilizare, completarea zonelor rare și programarea cositului în funcție de ritmul de creștere.', 1, 1);
 
INSERT INTO teste (id, id_lectie, premiu, timp_limita, punctaj_maxim, punctaj_minim) VALUES
(1, 1, 'images/premii/rosie.png', 300, 100, 60),
(2, 2, 'images/premii/ardei.png', 300, 100, 60),
(3, 3, 'images/premii/castravete.png', 240, 100, 60),
(4, 4, 'images/premii/stropitoare.png', 300, 100, 60),
(5, 5, 'images/premii/can_apa.png', 240, 100, 60),
(6, 6, 'images/premii/foarfece.png', 300, 100, 60),
(7, 7, 'images/premii/tutore.png', 240, 100, 60),
(8, 8, 'images/premii/lopata.png', 300, 100, 60),
(9, 9, 'images/premii/compost.png', 300, 100, 60),
(10, 10, 'images/premii/grebla.png', 240, 100, 60),
(11, 11, 'images/premii/coasa.png', 240, 100, 60);

-- Test 1 (Rosii)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(1, 1, 'La ce adâncime se seamănă semințele de roșii?', 0, 25),
(2, 1, 'Care este temperatura optimă pentru germinarea roșiilor?', 0, 25),
(3, 1, 'Când se subțiază răsadurile de roșii?', 0, 25),
(4, 1, 'Cât timp durează germinarea semințelor de roșii?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(1, '0.5-1 cm', 1), (1, '2-3 cm', 0), (1, '5 cm', 0), (1, '0.1 cm', 0),
(2, '20-25°C', 1), (2, '10-15°C', 0), (2, '30-35°C', 0), (2, '5-10°C', 0),
(3, 'Când au 2-3 frunze adevărate', 1), (3, 'Imediat după germinare', 0), (3, 'La 10 cm înălțime', 0), (3, 'Nu se subțiază', 0),
(4, '7-14 zile', 1), (4, '1-2 zile', 0), (4, '30 de zile', 0), (4, '3-4 săptămâni', 0);

-- Test 2 (Ardei)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(5, 2, 'Când se seamănă ardeii pentru răsaduri?', 0, 25),
(6, 2, 'La ce temperatură germinează cel mai bine ardeii?', 0, 25),
(7, 2, 'Cât durează germinarea ardeilor?', 0, 25),
(8, 2, 'Când se repică răsadurile de ardei?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(5, 'Ianuarie - Februarie', 1), (5, 'Aprilie - Mai', 0), (5, 'Iunie', 0), (5, 'Octombrie', 0),
(6, '25°C', 1), (6, '15°C', 0), (6, '35°C', 0), (6, '10°C', 0),
(7, '14-21 de zile', 1), (7, '3-5 zile', 0), (7, '2 luni', 0), (7, '7-10 zile', 0),
(8, 'Când au 4-5 frunze', 1), (8, 'Imediat după germinare', 0), (8, 'La 30 cm înălțime', 0), (8, 'Nu se repică', 0);

-- Test 3 (Castraveti)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(9, 3, 'La ce temperatură a solului se seamănă castraveții direct în grădină?', 0, 25),
(10, 3, 'Câte semințe se pun per cuib la castraveti?', 0, 25),
(11, 3, 'Care este distanța între cuiburi la castraveti?', 0, 25),
(12, 3, 'Cât durează germinarea castraveților?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(9, 'Peste 15°C', 1), (9, 'Peste 5°C', 0), (9, 'Peste 25°C', 0), (9, 'Orice temperatură', 0),
(10, '2-3 semințe', 1), (10, '10 semințe', 0), (10, 'O singură sămânță', 0), (10, '5-6 semințe', 0),
(11, '50-60 cm', 1), (11, '10 cm', 0), (11, '2 metri', 0), (11, '100 cm', 0),
(12, '5-7 zile', 1), (12, '30 de zile', 0), (12, '1-2 zile', 0), (12, '3-4 săptămâni', 0);

-- Test 4 (Irigare prin picurare)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(13, 4, 'Câtă apă economisește irigarea prin picurare față de irigarea tradițională?', 0, 25),
(14, 4, 'Când este recomandat să programezi irigarea?', 0, 25),
(15, 4, 'De ce este important filtrul de apă în sistemul de picurare?', 0, 25),
(16, 4, 'Cât timp durează o irigare în perioadele calde?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(13, 'Până la 70%', 1), (13, '10%', 0), (13, '90%', 0), (13, 'Nu economisește', 0),
(14, 'Dimineața devreme', 1), (14, 'La prânz', 0), (14, 'Noaptea târziu', 0), (14, 'Nu contează când', 0),
(15, 'Pentru a preveni înfundarea picurătorilor', 1), (15, 'Pentru a crește presiunea', 0), (15, 'Nu este important', 0), (15, 'Pentru a colora apa', 0),
(16, '30-45 minute', 1), (16, '5 minute', 0), (16, '3 ore', 0), (16, 'Toată ziua', 0);

-- Test 5 (Udat rosii)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(17, 5, 'Ce probleme cauzează udarea neregulată la roșii?', 0, 25),
(18, 5, 'Unde se udă corect roșiile?', 0, 25),
(19, 5, 'De câte ori pe săptămână se udă roșiile în zilele calde?', 0, 25),
(20, 5, 'Câți litri de apă are nevoie o plantă de roșii la o udare?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(17, 'Crăparea fructelor și putregaiul apical', 1), (17, 'Fructe mai mari', 0), (17, 'Culoare mai intensă', 0), (17, 'Nu cauzează probleme', 0),
(18, 'La baza plantei', 1), (18, 'Pe frunze', 0), (18, 'Pe fructe', 0), (18, 'Nu contează unde', 0),
(19, 'De 2-3 ori', 1), (19, 'O dată pe lună', 0), (19, 'De 10 ori', 0), (19, 'Zilnic de mai multe ori', 0),
(20, '2-3 litri', 1), (20, '10 litri', 0), (20, '100 ml', 0), (20, 'Nu contează', 0);

-- Test 6 (Copilit)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(21, 6, 'Ce sunt copilii la roșii?', 0, 25),
(22, 6, 'Când este cel mai bun moment pentru copilit?', 0, 25),
(23, 6, 'La ce dimensiune se îndepărtează copilii?', 0, 25),
(24, 6, 'De ce se copilesc roșiile?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(21, 'Lăstari care cresc în axila frunzelor', 1), (21, 'Frunze îngălbenite', 0), (21, 'Rădăcini aeriene', 0), (21, 'Flori sterile', 0),
(22, 'Dimineața pe timp uscat', 1), (22, 'Seara după ploaie', 0), (22, 'La prânz pe caniculă', 0), (22, 'Nu contează când', 0),
(23, 'La 2-5 cm lungime', 1), (23, 'Când sunt cât mai mari', 0), (23, 'Imediat ce apar', 0), (23, 'La 20 cm lungime', 0),
(24, 'Pentru a direcționa energia spre fructe', 1), (24, 'Pentru aspect decorativ', 0), (24, 'Nu există beneficii', 0), (24, 'Pentru a reduce înălțimea', 0);

-- Test 7 (Tutorare)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(25, 7, 'Care este înălțimea minimă a tutorilor pentru roșii?', 0, 25),
(26, 7, 'Când se instalează tutorii?', 0, 25),
(27, 7, 'La ce interval se leagă planta de tutor?', 0, 25),
(28, 7, 'Ce materiale se folosesc pentru legarea plantelor de tutori?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(25, '1.5 m', 1), (25, '30 cm', 0), (25, '3 metri', 0), (25, 'Nu contează înălțimea', 0),
(26, 'La plantare', 1), (26, 'Când planta are 1 metru', 0), (26, 'La recoltare', 0), (26, 'Nu sunt necesari tutori', 0),
(27, 'La fiecare 20-30 cm', 1), (27, 'O singură dată', 0), (27, 'La fiecare 2 m', 0), (27, 'Nu se leagă planta', 0),
(28, 'Sfori moi sau cleme speciale', 1), (28, 'Sârmă groasă', 0), (28, 'Cuie', 0), (28, 'Bandă adezivă', 0);

-- Test 8 (Sol)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(29, 8, 'Care este pH-ul optim pentru majoritatea legumelor?', 0, 25),
(30, 8, 'La ce adâncime se sapă solul pentru grădină?', 0, 25),
(31, 8, 'Ce se adaugă pentru a ridica pH-ul solului?', 0, 25),
(32, 8, 'Ce se incorporează în sol pentru a îmbunătăți structura?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(29, '6.0-7.0', 1), (29, '3.0-4.0', 0), (29, '8.0-9.0', 0), (29, 'pH-ul nu contează', 0),
(30, '30-40 cm', 1), (30, '5 cm', 0), (30, '1 metru', 0), (30, 'Nu se sapă', 0),
(31, 'Var', 1), (31, 'Sulf', 0), (31, 'Nisip', 0), (31, 'Apă', 0),
(32, 'Compost sau gunoi de grajd compostat', 1), (32, 'Pietriș', 0), (32, 'Nisip de plajă', 0), (32, 'Ciment', 0);

-- Test 9 (Compost)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(33, 9, 'Care este raportul ideal verde/brun pentru compost?', 0, 25),
(34, 9, 'Cum trebuie să fie grămada de compost ca umiditate?', 0, 25),
(35, 9, 'La ce interval se întoarce compostul?', 0, 25),
(36, 9, 'În cât timp este gata compostul?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(33, '1:3 verde/brun', 1), (33, 'Doar materiale verzi', 0), (33, '1:1 verde/brun', 0), (33, 'Doar materiale brune', 0),
(34, 'Ca un burete stors', 1), (34, 'Complet uscată', 0), (34, 'Îmbibată în apă', 0), (34, 'Nu contează umiditatea', 0),
(35, 'La fiecare 2-3 săptămâni', 1), (35, 'Zilnic', 0), (35, 'O dată pe an', 0), (35, 'Nu se întoarce', 0),
(36, '3-6 luni', 1), (36, 'O săptămână', 0), (36, '5 ani', 0), (36, 'Nu se termină niciodată', 0);

-- Test 10 (Unelte)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(37, 10, 'Care sunt uneltele esențiale pentru grădinărit?', 0, 25),
(38, 10, 'Cum se îngrijesc uneltele după folosire?', 0, 25),
(39, 10, 'Ce tip de mânere sunt recomandate pentru unelte?', 0, 25),
(40, 10, 'De ce este importantă curățarea uneltelor?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(37, 'Sapă, greblă, furcă, stropitoare, foarfece, mănuși', 1), (37, 'Doar o lopată', 0), (37, 'Mașină de tuns iarba', 0), (37, 'Nu sunt necesare unelte', 0),
(38, 'Se spală și se usucă', 1), (38, 'Se lasă afară în ploaie', 0), (38, 'Nu necesită îngrijire', 0), (38, 'Se vopsesc după fiecare folosire', 0),
(39, 'Ergonomice', 1), (39, 'Cât mai scurte', 0), (39, 'Din plastic ieftin', 0), (39, 'Nu contează tipul', 0),
(40, 'Pentru a preveni rugina și a prelungi durata de viață', 1), (40, 'Nu este importantă', 0), (40, 'Doar pentru aspect', 0), (40, 'Pentru a le face mai grele', 0);

-- Test 11 (Cosit)
INSERT INTO intrebare (id, id_test, textul_intrebarii, alegeri_multiple, punctaj) VALUES
(41, 11, 'De ce este important cositul regulat al ierbii?', 0, 25),
(42, 11, 'Cât din înălțimea ierbii este recomandat să tai într-o singură sesiune?', 0, 25),
(43, 11, 'Când este mai potrivit să cosești iarba?', 0, 25),
(44, 11, 'Ce efect are o lamă tocită asupra ierbii?', 0, 25);

INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta) VALUES
(41, 'Menține iarba densă și reduce buruienile', 1), (41, 'Oprește complet creșterea ierbii', 0), (41, 'Înlocuiește udarea', 0), (41, 'Nu are niciun efect', 0),
(42, 'Cel mult o treime', 1), (42, 'Jumătate din fir', 0), (42, 'Toată iarba până la sol', 0), (42, 'Nu contează cât se taie', 0),
(43, 'Când iarba nu este udă și temperatura este blândă', 1), (43, 'Imediat după ploaie', 0), (43, 'La prânz în zile caniculare', 0), (43, 'Doar noaptea', 0),
(44, 'Rupe iarba și lasă un aspect neuniform', 1), (44, 'Taie mai curat decât o lamă ascuțită', 0), (44, 'Fertilizează solul', 0), (44, 'Nu influențează cositul', 0);

INSERT INTO progres (id_utilizator, id_lectie, scor, finalizat, data_ultima_actualizare) VALUES
-- ion_popescu (id=2): a completat lectiile 1, 4, 8
(2, 1, 85, 1, '2026-04-15 10:30:00'),
(2, 4, 75, 1, '2026-04-20 14:00:00'),
(2, 8, 65, 1, '2026-05-01 09:00:00'),
-- maria_ionescu (id=3): a completat lectiile 1, 2, 3, 5, 9
(3, 1, 100, 1, '2026-04-10 11:00:00'),
(3, 2, 75, 1, '2026-04-12 15:00:00'),
(3, 3, 85, 1, '2026-04-18 10:00:00'),
(3, 5, 90, 1, '2026-04-25 13:00:00'),
(3, 9, 70, 1, '2026-05-05 16:00:00'),
-- andrei_popa (id=4): a completat lectia 1
(4, 1, 75, 1, '2026-05-10 09:00:00'),
-- elena_dumitrescu (id=5): a completat lectiile 1-7
(5, 1, 100, 1, '2026-03-20 10:00:00'),
(5, 2, 100, 1, '2026-03-25 11:00:00'),
(5, 3, 85, 1, '2026-04-01 10:00:00'),
(5, 4, 90, 1, '2026-04-05 14:00:00'),
(5, 5, 75, 1, '2026-04-10 09:00:00'),
(5, 6, 80, 1, '2026-04-15 13:00:00'),
(5, 7, 70, 1, '2026-04-20 15:00:00'),
-- mihai_constantin (id=6): a completat lectia 10
(6, 10, 75, 1, '2026-05-12 10:00:00');


UPDATE lectii SET dificultate = 'Avansat' WHERE id IN (8, 10);

INSERT INTO comentarii (id_lectie, id_utilizator, continut, data_publicare) VALUES
-- Lectia 1 (Cum sa semeni rosii)
(1, 3, 'Ghid foarte clar, am reușit să obțin răsaduri viguroase chiar de prima dată. Mulțumesc!', '2026-04-11 09:15:00'),
(1, 5, 'Sfatul cu înmuierea semințelor în apă caldă chiar funcționează — au răsărit în 6 zile.', '2026-04-12 18:42:00'),
(1, 2, 'Eu am pus 3 semințe per ghiveci și am rărit după. A mers perfect.', '2026-04-16 11:05:00'),
(1, 4, 'Aș vrea mai multe poze cu răsadurile în diferite faze de creștere.', '2026-05-11 08:30:00'),
-- Lectia 2 (Semanatul ardeilor)
(2, 5, 'Confirm, ardeii germinează mult mai greu. Covorașul termic chiar face diferența.', '2026-03-26 19:20:00'),
(2, 3, 'Am ratat călirea răsadurilor anul trecut și s-au ofilit imediat. Anul ăsta urmez pașii ca la carte.', '2026-04-13 10:00:00'),
-- Lectia 4 (Irigare prin picurare)
(4, 2, 'Am instalat sistemul anul trecut, economia de apă e reală. Recomand programatorul automat.', '2026-04-21 07:50:00'),
(4, 5, 'Atenție la filtru, mi s-au înfundat picurătorii și nu mi-am dat seama două săptămâni.', '2026-04-06 14:15:00'),
-- Lectia 5 (Udarea rosiilor)
(5, 3, 'Putregaiul apical chiar e un coșmar. De când ud constant, nu mai am probleme.', '2026-04-26 16:30:00'),
-- Lectia 6 (Copilit)
(6, 5, 'Am început să copilesc săptămânal și producția s-a dublat față de anul trecut.', '2026-04-16 17:00:00'),
-- Lectia 8 (Pregatirea solului)
(8, 2, 'Testul cu pumnul de pământ chiar funcționează, simplu și eficient.', '2026-05-02 12:10:00'),
-- Lectia 9 (Compost)
(9, 3, 'Lista cu ce NU se pune mi-a salvat compostul. Aruncasem produse lactate înainte.', '2026-05-06 09:45:00'),
-- Lectia 10 (Unelte)
(10, 6, 'Mulțumesc pentru recomandări, mi-am luat un set de bază și sunt foarte mulțumit.', '2026-05-13 11:25:00'),
(10, 4, 'Foarte util sfatul cu uleiul mineral pentru piesele metalice.', '2026-05-14 15:00:00');