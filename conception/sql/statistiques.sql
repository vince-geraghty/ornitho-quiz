CREATE TABLE jeux(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) UNIQUE NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    actif TINYINT NOT NULL DEFAULT 1
);

CREATE TABLE parties(
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT NOT NULL,
    jeu_id INT NOT NULL,
    region VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    nb_questions INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    FOREIGN KEY (jeu_id) REFERENCES jeux(id)
);

insert into jeux(nom, code) values
('Trouvez l''intrus', 'jeu1'),
('Chant ou Cri?', 'jeu2'),
('Son de l''oiseau', 'jeu3'),
('Nom de l''oiseau', 'jeu4');