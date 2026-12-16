CREATE TABLE UTILISATEUR(
   id_utilisateur INT AUTO_INCREMENT,
   nom VARCHAR(100)  NOT NULL,
   prenom VARCHAR(100) ,
   email VARCHAR(150)  NOT NULL,
   mot_de_passe VARCHAR(255)  NOT NULL,
   nom_entreprise BOOLEAN,
   actif BOOLEAN NOT NULL,
   date_creation DATETIME NOT NULL,
   derniere_connexion DATETIME,
   role VARCHAR(50)  NOT NULL,
   PRIMARY KEY(id_utilisateur),
   UNIQUE(nom_entreprise)
);

CREATE TABLE QUIZ(
   id_quiz INT,
   titre VARCHAR(200)  NOT NULL,
   description TEXT,
   type VARCHAR(20)  NOT NULL,
   statut VARCHAR(20)  NOT NULL,
   actif BOOLEAN NOT NULL,
   token_lien VARCHAR(64)  NOT NULL,
   date_creation DATETIME NOT NULL,
   date_lancement DATETIME,
   date_cloture DATETIME,
   id_utilisateur INT NOT NULL,
   PRIMARY KEY(id_quiz),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
);

CREATE TABLE QUESTION(
   id_question INT,
   num_question INT NOT NULL,
   enonce TEXT NOT NULL,
   type VARCHAR(20)  NOT NULL,
   points INT,
   id_quiz INT NOT NULL,
   PRIMARY KEY(id_question),
   FOREIGN KEY(id_quiz) REFERENCES QUIZ(id_quiz)
);

CREATE TABLE CHOIX(
   id_choix INT,
   num_choix INT NOT NULL,
   libelle VARCHAR(255)  NOT NULL,
   est_correct BOOLEAN,
   id_question INT NOT NULL,
   PRIMARY KEY(id_choix),
   FOREIGN KEY(id_question) REFERENCES QUESTION(id_question)
);

CREATE TABLE participe(
   id_utilisateur INT,
   id_quiz INT,
   date_fin DATETIME,
   note_obtenue DECIMAL(5,2)  ,
   date_debut DATETIME NOT NULL,
   PRIMARY KEY(id_utilisateur, id_quiz),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur),
   FOREIGN KEY(id_quiz) REFERENCES QUIZ(id_quiz)
);

CREATE TABLE choisis(
   id_utilisateur INT,
   id_choix INT,
   PRIMARY KEY(id_utilisateur, id_choix),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur),
   FOREIGN KEY(id_choix) REFERENCES CHOIX(id_choix)
);

CREATE TABLE repond(
   id_utilisateur INT,
   id_question INT,
   contenu_reponse_libre VARCHAR(50) ,
   PRIMARY KEY(id_utilisateur, id_question),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur),
   FOREIGN KEY(id_question) REFERENCES QUESTION(id_question)
);
