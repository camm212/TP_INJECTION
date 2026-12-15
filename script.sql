DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS users;


CREATE TABLE users (
    id        SERIAL PRIMARY KEY,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    email     VARCHAR(100) NOT NULL,
    password  VARCHAR(100) NOT NULL,   -- en clair, volontairement
    role      VARCHAR(20)  NOT NULL DEFAULT 'user'
);

CREATE TABLE produits (
    id    SERIAL PRIMARY KEY,
    nom   VARCHAR(100) NOT NULL,
    prix  NUMERIC(8,2) NOT NULL
);


CREATE TABLE messages (
    id      SERIAL PRIMARY KEY,
    auteur  VARCHAR(50) NOT NULL,
    contenu TEXT NOT NULL
);

INSERT INTO users (username, email, password, role) VALUES
    ('admin',  'admin@exemple.local',  'SuperSecret123', 'admin'),
    ('alice',  'alice@exemple.local',  'azerty',         'user'),
    ('bob',    'bob@exemple.local',    'password',       'user'),
    ('claire', 'claire@exemple.local', '123456',         'user');

INSERT INTO produits (nom, prix) VALUES
    ('Clavier mécanique', 79.90),
    ('Souris sans fil',   29.99),
    ('Écran 24 pouces',  149.00),
    ('Casque audio',      59.50),
	('Clavier sans fil', 179.90),
    ('Webcam HD',         45.00);

INSERT INTO messages (auteur, contenu) VALUES
    ('alice',  'Bonjour à tous !'),
    ('bob',    'Quelqu''un a le cours de jeudi ?'),
    ('claire', 'Le TP est en salle 12.'),
    ('admin',  'Pensez à rendre vos projets vendredi.');