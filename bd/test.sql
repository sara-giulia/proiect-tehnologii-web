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

CREATE TABLE test_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_test INT NOT NULL,
    id_utilizator INT NOT NULL,
    started_at TIMESTAMP,
    ended_at TIMESTAMP,
    attempt_status ENUM('FINALIZAT', 'IN_PROGRES') NOT NULL DEFAULT 'IN_PROGRES',
    FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE
)

CREATE TABLE answer_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_attempt INT NOT NULL,
    id_intrebare INT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_attempt) REFERENCES test_attempt(id) ON DELETE CASCADE,
    FOREIGN KEY (id_intrebare) REFERENCES intrebare(id) ON DELETE CASCADE
)

CREATE TABLE option_attempt(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_optiune INT NOT NULL,
    id_answer INT NOT NULL
)

CREATE TABLE test_result(
    id_attempt INT NOT NULL,
    id_utilizator INT NOT NULL,
    id_test INT NOT NULL,
    score INT NOT NULL,
    passed BOOLEAN NOT NULL DEFAULT FALSE,
    completed_at TIMESTAMP NOT NULL DEFAULT NOW,

    FOREIGN KEY (id_test) REFERENCES teste(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilizator) REFERENCES utilizatori(id) ON DELETE CASCADE,
    FOREIGN KEY (id_attempt) REFERENCES test_attempt(id) ON DELETE CASCADE,
    UNIQUE(id_utilizator, id_test, id_attempt) 
)