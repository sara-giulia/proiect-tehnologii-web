CREATE TABLE utilizatori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    parola VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    poza_profil VARCHAR(200),
    data_inregistrare DATETIME DEFAULT CURRENT_TIMESTAMP,
    status_cont ENUM('Activ', 'Banned') DEFAULT 'Activ'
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
    rank INT DEFAULT 1 -- 1 - creator de lectii, 2 - admin, 3 - admin cu drepturi maxime
);

CREATE TABLE permisiuni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_admin INT, FOREIGN KEY (id_admin) REFERENCES admin(id),
    can_manage_users BOOLEAN DEFAULT FALSE, -- are permisiunea de a gestiona utilizatori normali
    can_manage_content BOOLEAN DEFAULT FALSE, -- poate sterge lectii, adauga lectii noi etc.
    can_manage_admins BOOLEAN DEFAULT FALSE -- administreaza admini de rang inferior
);

