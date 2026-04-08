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
    imagine VARCHAR(200)
);

CREATE TABLE lectii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titlu VARCHAR(128) NOT NULL DEFAULT 'Lectie fara titlu',
    descriere TEXT DEFAULT 'Adauga descriere',
    dificultate ENUM('Începător', 'Intermediar', 'Avansat') NOT NULL DEFAULT 'Începător',
    continut TEXT DEFAULT 'Adauga continut',
    id_categorie INT, FOREIGN KEY (id_categorie) REFERENCES categorii(id),
    id_autor INT, FOREIGN KEY (id_autor) REFERENCES utilizatori(id),
    moment_propice VARCHAR(100),
    data_publicare DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE campuri_lectie(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lectie INT, FOREIGN KEY(id_lectie) REFERENCES lectii(id),
    imagine VARCHAR(200),
    pozitionare_imagine ENUM('Stanga', 'Dreapta', 'Mijloc') DEFAULT 'Mijloc',
    continut TEXT,
    sfat_practic TEXT,
    ordine INT NOT NULL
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

INSERT INTO categorii (nume, descriere, imagine) VALUES
('Semănat', 'Totul despre semințe și răsaduri', 'images/semanat.png'),
('Irigare', 'Tehnici pentru udarea corectă', 'images/irigare.png'),
('Îngrijire', 'Tăiere, tutorare și protecție', 'images/ingrijire.png'),
('Sol și îngrășăminte', 'Tipuri de sol și nutrienți', 'images/sol.png'),
('Unelte', 'Uneltele esențiale pentru grădinărit', 'images/unelte.png');


--- ce trebuie sa mai pui dupa ultimul push ca sa modifici tabelele:
ALTER TABLE lectii
DROP COLUMN imagine_1 VARCHAR(200),
DROP COLUMN text_1 TEXT,
DROP COLUMN sfat_practic TEXT,
DROP COLUMN imagine_2 VARCHAR(200),
DROP COLUMN text_2 TEXT,
DROP COLUMN imagine_3 VARCHAR(200),
DROP COLUMN text_3 TEXT,
DROP COLUMN imagine_4 VARCHAR(200),
DROP COLUMN text_4 TEXT,

CREATE TABLE campuri_lectie(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lectie INT, FOREIGN KEY(id_lectie) REFERENCES lectii(id),
    imagine VARCHAR(200),
    pozitionare_imagine ENUM('Stanga', 'Dreapta', 'Mijloc') DEFAULT 'Mijloc',
    continut TEXT,
    sfat_practic TEXT,
    ordine INT NOT NULL
);