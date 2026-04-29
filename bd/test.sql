CREATE TABLE teste(
    id INT AUTO_INCREMENT PRIMARY KEY,                        
    id_lectie INT NOT NULL,
    premiu VARCHAR(200),
    timp_limita INT NOT NULL,
    punctaj_maxim INT NOT NULL,
    punctaj_minim INT NOT NULL,
    CONSTRAINT chk_punctaj_max CHECK (punctaj_maxim <= 100),
    FOREIGN KEY (id_lectie) REFERENCES lectii(id) ON DELETE CASCADE
);

CREATE TABLE intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,                        
    id_test INT NOT NULL,
    textul_intrebarii VARCHAR(200) NOT NULL,
    imagine_asociata VARCHAR(200),
    alegeri_multiple BOOLEAN DEFAULT FALSE,
    punctaj INT NOT NULL,
    FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE 
);

CREATE TABLE optiuni_intrebare(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_intrebare INT NOT NULL,
    textul_optiunii VARCHAR(200) NOT NULL,
    este_corecta BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_intrebare) REFERENCES intrebare(id) ON DELETE CASCADE
);

CREATE TABLE test_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_test INT NOT NULL,
    id_utilizator INT NOT NULL,
    score INT DEFAULT 0,
    passed BOOLEAN DEFAULT FALSE,
    started_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    attempt_status ENUM('FINALIZAT', 'IN_PROGRES') NOT NULL DEFAULT 'IN_PROGRES',
    FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    UNIQUE(id_utilizator, id_test)
);

CREATE TABLE answer_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_attempt INT NOT NULL,
    id_intrebare INT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_attempt) REFERENCES test_attempt(id) ON DELETE CASCADE,
    FOREIGN KEY (id_intrebare) REFERENCES intrebare(id) ON DELETE CASCADE
);

CREATE TABLE option_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_optiune INT NOT NULL,
    id_answer INT NOT NULL,

    FOREIGN KEY (id_optiune) REFERENCES optiuni_intrebare(id) ON DELETE CASCADE,
    FOREIGN KEY (id_answer) REFERENCES answer_attempt(id) ON DELETE CASCADE
);

--Modifica cand te apuci iar de lucru

ALTER TABLE intrebare
MODIFY id_test INT NOT NULL;
ALTER TABLE teste
MODIFY id_lectie INT NOT NULL;
ALTER TABLE optiuni_intrebare
MODIFY id_intrebare INT NOT NULL;
