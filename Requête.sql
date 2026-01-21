USE salledesport;

-- Table des membres
CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    date_naissance DATE,
    date_inscription DATE NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des horaires
CREATE TABLE horaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jour_semaine ENUM('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche') NOT NULL,
    heure_ouverture TIME NOT NULL,
    heure_fermeture TIME NOT NULL,
    statut ENUM('ouvert', 'fermé') DEFAULT 'ouvert',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des machines
CREATE TABLE machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    categorie ENUM('cardio', 'musculation', 'poids_libres', 'fonctionnel') NOT NULL,
    description TEXT,
    image VARCHAR(255),
    muscles_cibles VARCHAR(255),
    difficulte ENUM('débutant', 'intermédiaire', 'avancé') DEFAULT 'débutant',
    disponible BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insérer des données de test pour les horaires
INSERT INTO horaires (jour_semaine, heure_ouverture, heure_fermeture) VALUES
('Lundi', '06:00:00', '22:00:00'),
('Mardi', '06:00:00', '22:00:00'),
('Mercredi', '06:00:00', '22:00:00'),
('Jeudi', '06:00:00', '22:00:00'),
('Vendredi', '06:00:00', '22:00:00'),
('Samedi', '08:00:00', '20:00:00'),
('Dimanche', '08:00:00', '18:00:00');

