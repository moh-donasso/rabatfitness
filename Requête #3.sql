USE salledesport;

-- Ajout de "IF NOT EXISTS"
CREATE TABLE IF NOT EXISTS abonnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    type_abonnement ENUM('mensuel', 'trimestriel', 'semestriel', 'annuel') NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('actif', 'expire', 'annule') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE
);

-- Note : Attention, si vous relancez ce script plusieurs fois, 
-- les mêmes données de test seront insérées à chaque fois.
INSERT INTO abonnements (membre_id, type_abonnement, prix, date_debut, date_fin, statut) VALUES
(2, 'mensuel', 300.00, '2026-01-01', '2026-01-31', 'actif'),
(3, 'trimestriel', 800.00, '2025-12-01', '2026-02-28', 'actif');
DELETE FROM abonnements WHERE id>2;