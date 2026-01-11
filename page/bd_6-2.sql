
-- Création de la table pays
CREATE TABLE pays (
    code CHAR(2) PRIMARY KEY,
    libelle VARCHAR(75) NOT NULL
);

-- Insertion des données dans la table pays
INSERT INTO pays (code, libelle) VALUES 
('CN', 'Chine'),
('DE', 'Allemagne'),
('DK', 'Danemark'),
('ES', 'Espagne'),
('GR', 'Grèce'),
('IT', 'Italie'),
('NO', 'Norvège'),
('SE', 'Suède');

-- Création de la table demande_info
CREATE TABLE demande_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    telephone VARCHAR(14),
    deja_contacte CHAR(1),
    code_pays CHAR(2),
    besoin VARCHAR(300),
    FOREIGN KEY (code_pays) REFERENCES pays(code)
);




CREATE TABLE profil (
    code CHAR(2) PRIMARY KEY,
    libelle VARCHAR(75)
);

INSERT INTO profil (code, libelle) VALUES
('A', 'Administrateur'),
('E', 'Employé');

