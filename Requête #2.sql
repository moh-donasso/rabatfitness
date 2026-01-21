USE salledesport;
DELETE FROM admins WHERE username = 'admin';

-- Créer un nouvel admin avec le bon mot de passe
INSERT INTO admins (username, email, password, nom, prenom) 
VALUES (
    'admin', 
    'admin@salledesport.ma', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'Administrateur', 
    'Système'
);
USE salledesport;

DELETE FROM admins WHERE username = 'admin';

INSERT INTO admins (username, email, password, nom, prenom) VALUES (
    'admin',
    'admin@salledesport.ma',
    '$2y$12$LOWYU.j8REI1Inr9FFsBgeNRgeO0gBJwSRnTea4X2V7TdoZdGZwLW',
    'Admin',
    'Système'
);
SELECT * FROM admins WHERE username = 'admin';