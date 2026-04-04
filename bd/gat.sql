CREATE TABLE utilizatori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    parola VARCHAR(255) NOT NULL,
    data_inregistrare DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL,
    descriere TEXT,
    imagine VARCHAR(200)
);

INSERT INTO categorii (nume, descriere, imagine) VALUES
('Semănat', 'Totul despre semințe și răsaduri', 'images/semanat.png'),
('Irigare', 'Tehnici pentru udarea corectă', 'images/irigare.png'),
('Îngrijire', 'Tăiere, tutorare și protecție', 'images/ingrijire.png'),
('Sol și îngrășăminte', 'Tipuri de sol și nutrienți', 'images/sol.png'),
('Unelte', 'Uneltele esențiale pentru grădinărit', 'images/unelte.png');

ALTER TABLE utilizatori ADD puncte INT DEFAULT 0;
