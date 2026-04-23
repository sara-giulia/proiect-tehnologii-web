CREATE TABLE categorii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL,
    descriere TEXT,
    imagine VARCHAR(200),
    imagine_banner VARCHAR(200)
);

INSERT INTO categorii (nume, descriere, imagine, imagine_banner) VALUES
('Semănat', 'Totul despre semințe și răsaduri', 'images/index/semanat.png', 'images/categorii/semanat.jpg'),
('Irigare', 'Tehnici pentru udarea corectă', 'images/index/irigare.png', 'images/categorii/irigat.jpg'),
('Îngrijire', 'Tăiere, tutorare și protecție', 'images/index/ingrijire.png', 'images/categorii/ingrijire.jpg'),
('Sol și îngrășăminte', 'Tipuri de sol și nutrienți', 'images/index/sol.png', 'images/categorii/sol.jpg'),
('Unelte', 'Uneltele esențiale pentru grădinărit', 'images/index/unelte.png', 'images/categorii/unelte.jpg');

CREATE TABLE lectii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titlu VARCHAR(128) NOT NULL DEFAULT 'Lectie fara titlu',
    descriere TEXT DEFAULT 'Adauga descriere',
    dificultate ENUM('Începător', 'Intermediar', 'Avansat') NOT NULL DEFAULT 'Începător',
    id_categorie INT, FOREIGN KEY (id_categorie) REFERENCES categorii(id) ON DELETE SET NULL,
    id_autor INT, FOREIGN KEY (id_autor) REFERENCES utilizatori(id) ON DELETE CASCADE,
    moment_propice VARCHAR(100),
    data_publicare DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('draft', 'publicata') DEFAULT 'draft',
    imagine_banner VARCHAR(200)
);

CREATE TABLE campuri_lectie(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lectie INT, FOREIGN KEY(id_lectie) REFERENCES lectii(id) ON DELETE CASCADE,
    imagine VARCHAR(200),
    pozitionare_imagine ENUM('Stanga', 'Dreapta', 'Mijloc') DEFAULT 'Mijloc',
    continut TEXT,
    sfat_practic TEXT,
    ordine INT NOT NULL,
    tip INT DEFAULT 1 -- 1 - paragraf de text, 2 - imagine, 3 - sfat practic, 4 - secțiune 2 coloane
);

-- tipul 4 stocheaza un json in continut de tipul
-- {
--     "tip_stanga": "",  // text sau imagine
--     "tip_dreapta": "",  // text sau imagine
--     "text_stanga": "",  // continut sau sir gol
--     "text_dreapta": "",
--     "img_stanga": "",
--     "img_dreapta": ""
-- }

CREATE TABLE progres(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT, FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    id_lectie INT, FOREIGN KEY (id_lectie) REFERENCES lectii(id) ON DELETE CASCADE,
    scor INT DEFAULT 0,
    data_ultima_actualizare DATETIME DEFAULT CURRENT_TIMESTAMP, 
    finalizat BOOLEAN DEFAULT FALSE, 

    -- Progresul este gestionat unic, pentru a evita duplicatele si a mentine o evidenta clara
    -- a progresului fiecarui utilizator pentru fiecare lectie. 

    UNIQUE(id_utilizator, id_lectie) 

);

CREATE TABLE teste(
    id INT AUTO_INCREMENT PRIMARY KEY,                        
    id_lectie INT,
    premiu VARCHAR(200),
    timp_limita INT NOT NULL,
    punctaj_maxim INT NOT NULL,
    punctaj_minim INT NOT NULL,
    CONSTRAINT chk_punctaj_max CHECK (punctaj_maxim <= 100), --constrangerea se adauga in interior direct
    FOREIGN KEY (id_lectie) REFERENCES lectii(id) ON DELETE CASCADE
);

CREATE TABLE intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,                        
    id_test INT,
    textul_intrebarii VARCHAR(200) NOT NULL,
    imagine_asociata VARCHAR(200),
    alegeri_multiple BOOLEAN DEFAULT FALSE,
    punctaj INT NOT NULL,
    FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE 
);

CREATE TABLE optiuni_intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_intrebare INT,
    textul_optiunii VARCHAR(200) NOT NULL,
    este_corecta BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_intrebare) REFERENCES intrebare(id) ON DELETE CASCADE
);

CREATE TABLE gradina (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT,
    id_lectie INT,
    data_castig DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    FOREIGN KEY (id_lectie) REFERENCES lectii(id) ON DELETE CASCADE,
    UNIQUE(id_utilizator, id_lectie)
);
