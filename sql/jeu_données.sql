-- =====================================================
-- 1. UTILISATEUR (école)
-- =====================================================
INSERT INTO UTILISATEUR (id_utilisateur, nom, prenom, email, mot_de_passe, nom_entreprise, actif, date_creation, derniere_connexion, role)
VALUES (
    1000000,
    'Lycée Jean Moulin',
    NULL,
    'contact@lycee-jeanmoulin.fr',
    '$2y$10$e0NRjPjWlGqOq5ZlqF5vXeJ9YxK2bH7uN3mQ8sT4vW6xC1zA2bD3e', -- hash bcrypt exemple : "motdepasse123"
    TRUE,
    TRUE,
    '2026-09-01 08:30:00',
    '2026-12-16 17:45:00',
    'ecole'
);

-- =====================================================
-- 2. QUIZ
-- =====================================================
INSERT INTO QUIZ (id_quiz, titre, description, type, statut, actif, token_lien, date_creation, date_lancement, date_cloture, id_utilisateur)
VALUES (
    1,
    'Quiz de Géographie - Niveau 3ème',
    'Testez vos connaissances sur les continents, les capitales et les reliefs du monde.',
    'qcm',
    'publie',
    TRUE,
    'a3f8d2e91c7b4f609e1d5a8c2b7f4e30',
    '2026-11-20 10:00:00',
    '2026-12-01 08:00:00',
    '2026-12-31 23:59:59',
    1
);

-- =====================================================
-- 3. QUESTIONS (5 questions)
-- =====================================================
INSERT INTO QUESTION (id_question, num_question, enonce, type, points, id_quiz) VALUES
(1, 1, 'Quel est le plus grand continent du monde en superficie ?', 'qcm', 2, 1),
(2, 2, 'Quelle est la capitale de l''Australie ?', 'qcm', 2, 1),
(3, 3, 'Quel fleuve est le plus long du monde ?', 'qcm', 2, 1),
(4, 4, 'Quel est le plus haut sommet du monde ?', 'qcm', 2, 1),
(5, 5, 'Dans quel océan se trouve l''île de Madagascar ?', 'qcm', 2, 1);

-- =====================================================
-- 4. CHOIX (4 par question, est_correct sur la bonne réponse)
-- =====================================================
-- Question 1 : le plus grand continent
INSERT INTO CHOIX (id_choix, num_choix, libelle, est_correct, id_question) VALUES
(1,  1, 'L''Afrique',        FALSE, 1),
(2,  2, 'L''Amérique du Nord', FALSE, 1),
(3,  3, 'L''Asie',           TRUE,  1),
(4,  4, 'L''Europe',         FALSE, 1);

-- Question 2 : capitale de l'Australie
INSERT INTO CHOIX (id_choix, num_choix, libelle, est_correct, id_question) VALUES
(5,  1, 'Sydney',    FALSE, 2),
(6,  2, 'Melbourne', FALSE, 2),
(7,  3, 'Canberra',  TRUE,  2),
(8,  4, 'Perth',     FALSE, 2);

-- Question 3 : le plus long fleuve
INSERT INTO CHOIX (id_choix, num_choix, libelle, est_correct, id_question) VALUES
(9,  1, 'Le Nil',     TRUE,  3),
(10, 2, 'L''Amazone', FALSE, 3),
(11, 3, 'Le Yangtsé', FALSE, 3),
(12, 4, 'Le Mississippi', FALSE, 3);

-- Question 4 : le plus haut sommet
INSERT INTO CHOIX (id_choix, num_choix, libelle, est_correct, id_question) VALUES
(13, 1, 'Le K2',            FALSE, 4),
(14, 2, 'L''Everest',       TRUE,  4),
(15, 3, 'Le Kilimandjaro',  FALSE, 4),
(16, 4, 'Le Mont Blanc',    FALSE, 4);

-- Question 5 : océan de Madagascar
INSERT INTO CHOIX (id_choix, num_choix, libelle, est_correct, id_question) VALUES
(17, 1, 'L''océan Atlantique', FALSE, 5),
(18, 2, 'L''océan Indien',     TRUE,  5),
(19, 3, 'L''océan Pacifique',  FALSE, 5),
(20, 4, 'L''océan Arctique',   FALSE, 5);