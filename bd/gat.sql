CREATE TABLE utilizatori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    parola VARCHAR(255) NOT NULL,
    data_inregistrare DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Initial doream sa includ si o tabela de tip leaderboard, dar ar fi redudanta, intrucat
-- se poate realiza lejer cu un query care sa sorteze utilizatorii in functie de punctaj
CREATE TABLE utilizatori_normali (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT, FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    puncte INT DEFAULT 0
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT, FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    rank INT DEFAULT 1 -- 1 - admin de baza, 2 - super admin
);

CREATE TABLE permisiuni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_admin INT, FOREIGN KEY (id_admin) REFERENCES admin(id),
    can_manage_users BOOLEAN DEFAULT FALSE, -- are permisiunea de a gestiona utilizatori normali
    can_manage_content BOOLEAN DEFAULT FALSE, -- poate sterge lectii, adauga lectii noi etc.
    can_manage_admins BOOLEAN DEFAULT FALSE -- administreaza admini de rang inferior
);

CREATE TABLE categorii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL,
    descriere TEXT,
    imagine VARCHAR(200),
    imagine_banner VARCHAR(200)
);

CREATE TABLE lectii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titlu VARCHAR(128) NOT NULL DEFAULT 'Lectie fara titlu',
    descriere TEXT DEFAULT 'Adauga descriere',
    dificultate ENUM('Începător', 'Intermediar', 'Avansat') NOT NULL DEFAULT 'Începător',
    continut TEXT DEFAULT 'Adauga continut',
    id_categorie INT, FOREIGN KEY (id_categorie) REFERENCES categorii(id) ON DELETE SET NULL,
    id_autor INT, FOREIGN KEY (id_autor) REFERENCES utilizatori(id) ON DELETE CASCADE,
    moment_propice VARCHAR(100),
    data_publicare DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE campuri_lectie(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lectie INT, FOREIGN KEY(id_lectie) REFERENCES lectii(id) ON DELETE CASCADE,
    imagine VARCHAR(200),
    pozitionare_imagine ENUM('Stanga', 'Dreapta', 'Mijloc') DEFAULT 'Mijloc',
    continut TEXT,
    sfat_practic TEXT,
    ordine INT NOT NULL,
    tip INT DEFAULT 1
);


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

INSERT INTO categorii (nume, descriere, imagine, imagine_banner) VALUES
('Semănat', 'Totul despre semințe și răsaduri', 'images/index/semanat.png', 'images/categorii/semanat.jpg'),
('Irigare', 'Tehnici pentru udarea corectă', 'images/index/irigare.png', 'images/categorii/irigat.jpg'),
('Îngrijire', 'Tăiere, tutorare și protecție', 'images/index/ingrijire.png', 'images/categorii/ingrijire.jpg'),
('Sol și îngrășăminte', 'Tipuri de sol și nutrienți', 'images/index/sol.png', 'images/categorii/sol.jpg'),
('Unelte', 'Uneltele esențiale pentru grădinărit', 'images/index/unelte.png', 'images/categorii/unelte.jpg');

CREATE TABLE teste(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lectie INT FOREIGN KEY (id_lectie) REFERENCES lectii(id) ON DELETE CASCADE,
    premiu VARCHAR(200),
    timp_limita INT NOT NULL,
    punctaj_maxim INT NOT NULL,
    punctaj_minim INT NOT NULL
);

ALTER TABLE teste
ADD CONSTRAINT chk_punctaj_max
CHECK (punctaj_maxim <= 100);

CREATE TABLE intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_test INT FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE,
    textul_intrebarii VARCHAR(200) NOT NULL,
    imagine_asociata VARCHAR(200),
    alegeri_multiple BOOLEAN DEFAULT FALSE,
    raspuns_partial BOOLEAN DEFAULT FALSE,
    punctaj_complet INT NOT NULL,
    punctaj_partial INT NOT NULL
);

CREATE TABLE optiuni_intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_intrebare INT FOREIGN KEY (id_intrebare) REFERENCES intrebare(id) ON DELETE CASCADE,
    textul_optiunii VARCHAR(200) NOT NULL,
    este_corecta BOOLEAN DEFAULT FALSE
);

-- acest path                                                                     ^^^^^^^^^^^^^^^^^^^^^^^

-- ultimele adaugari:
ALTER TABLE lectii
DROP FOREIGN KEY lectii_ibfk_1;

ALTER TABLE lectii
ADD CONSTRAINT lectii_ibfk_1
FOREIGN KEY (id_categorie)
REFERENCES categorii(id)
ON DELETE SET NULL;


ALTER TABLE lectii
DROP FOREIGN KEY lectii_ibfk_2;

ALTER TABLE lectii
ADD CONSTRAINT lectii_ibfk_2
FOREIGN KEY (id_autor)
REFERENCES utilizatori(id)
ON DELETE CASCADE;

ALTER TABLE campuri_lectie
DROP FOREIGN KEY campuri_lectie_ibfk_1;

ALTER TABLE campuri_lectie
ADD CONSTRAINT campuri_lectie_ibfk_1
FOREIGN KEY (id_lectie)
REFERENCES lectii(id)
ON DELETE CASCADE;

-- am adaugat niste constrangeri noi pe cheile straine ca sa nu mai fie probleme cand stergi o lectie sau categorie
