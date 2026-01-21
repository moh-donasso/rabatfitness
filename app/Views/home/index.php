<?php
/**
 * Vue : Page d'accueil publique
 * Page vitrine pour présenter la salle de sport aux visiteurs
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>rabatfitness</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Style personnalisé -->
    <style>
        /* Hero Section (Bannière) */
.hero {
    /* Cette ligne met l'image et ajoute un voile noir pour qu'on puisse lire le texte */
   background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
            url('<?= base_url("images/egerie1.jpg") ?>');
    
    background-size: cover;      /* L'image prend toute la place */
    background-position: center;  /* L'image est centrée */
    color: white;
    padding: 120px 0;
    text-align: center;
}
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }
        
        .section-title p {
            color: #666;
            font-size: 1.1rem;
        }
        
        /* Cartes de statistiques */
        .stat-card {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        /* Cartes machines */
        .machine-card {
            transition: transform 0.3s;
            height: 100%;
        }
        
        .machine-card:hover {
            transform: scale(1.05);
        }
        
        /* Horaires */
        /* Nouveau style pour les horaires */
.horaires-container {
    background: #1a1a1a; /* Fond noir moderne */
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    color: white;
    border-left: 5px solid #667eea; /* Barre de couleur sur le côté */
}

.horaire-ligne {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #333;
    transition: all 0.3s;
}

.horaire-ligne:last-child {
    border-bottom: none;
}

.horaire-ligne:hover {
    background: rgba(255, 255, 255, 0.05);
    padding-left: 10px;
}

.jour-nom {
    font-weight: bold;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.heure-valeur {
    font-family: 'Courier New', Courier, monospace; /* Style horloge */
    font-size: 1.1rem;
    color: #00d4ff; /* Couleur néon bleu */
}

.badge-statut {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}
        
        /* Formulaire de contact */
        .contact-form {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        /* Footer */
        footer {
            background: #333;
            color: white;
            padding: 30px 0;
            text-align: center;
        }
        
        /* Navbar admin (petite) */
        .admin-nav {
            background: #1a1a1a;
            padding: 10px 0;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 0.9rem;
        }
        
        .admin-nav a:hover {
            color: #667eea;
        }
    </style>
</head>
<body>
    
<!-- BARRE D'ADMINISTRATION (en haut, discrète) -->
<div class="admin-nav">
    <div class="container">
        <div class="text-end">
            <?php if (session()->get('admin_connecte')): ?>
                <!-- Si connecté : afficher nom et liens admin -->
                <small class="text-white-50">Connecté en tant que :</small>
                <strong class="text-white"><?= session()->get('admin_prenom') ?></strong>
                <a href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="<?= base_url('membres') ?>">
                    <i class="bi bi-people"></i> Membres
                </a>
                <a href="<?= base_url('horaires') ?>">
                    <i class="bi bi-clock"></i> Horaires
                </a>
                <a href="<?= base_url('machines') ?>">
                    <i class="bi bi-gear"></i> Machines
                </a>
                <a href="<?= base_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            <?php else: ?>
                <!-- Si non connecté : afficher uniquement le lien de connexion -->
                <small class="text-white-50">Espace admin :</small>
                <a href="<?= base_url('auth/login') ?>">
                    <i class="bi bi-shield-lock"></i> Connexion
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
    
    <!-- HERO SECTION (Bannière principale) -->
<section class="hero">
        <div class="container">
            <h1>
                <i class="bi bi-lightning-charge"></i>
                Bienvenue à RabatFitness
            </h1>
            <p class="lead">
                Le sport, votre nouveau style de vie.
            </p>
            <a href="#contact" class="btn btn-light btn-lg">
                <i class="bi bi-envelope"></i> Nous Contacter
            </a>
            <a href="#machines" class="btn btn-outline-light btn-lg ms-2">
                <i class="bi bi-gear"></i> Découvrir nos Équipements
            </a>
        </div>
    </section>
    <!-- MESSAGES DE SUCCÈS/ERREUR -->
    <div class="container mt-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- SECTION STATISTIQUES -->
    <section style="background: #f8f9fa;">
        <div class="container">
            <div class="row">
                
                <!-- Stat 1 : Membres -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <i class="bi bi-people text-primary"></i>
                        <h3 class="text-primary"><?= $totalMembres ?>+</h3>
                        <p class="text-muted mb-0">Membres actifs</p>
                    </div>
                </div>
                
                <!-- Stat 2 : Machines -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <i class="bi bi-gear text-success"></i>
                        <h3 class="text-success"><?= $totalMachines ?>+</h3>
                        <p class="text-muted mb-0">Équipements modernes</p>
                    </div>
                </div>
                
                <!-- Stat 3 : Années d'expérience -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <i class="bi bi-trophy text-warning"></i>
                        <h3 class="text-warning">10+</h3>
                        <p class="text-muted mb-0">Années d'expérience</p>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    
    <!-- SECTION HORAIRES -->
 <section id="horaires" style="background: #f0f2f5;">
    <div class="container">
        <div class="section-title">
            <h2><i class="bi bi-clock-history"></i> Nos Horaires</h2>
            <p>Préparez votre séance selon vos disponibilités</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="horaires-container">
                    <?php foreach ($horaires as $horaire): ?>
                        <div class="horaire-ligne">
                            <div class="jour-nom">
                                <?= esc($horaire['jour_semaine']) ?>
                            </div>
                            
                            <div class="heure-valeur">
                                <?php if ($horaire['statut'] === 'ouvert'): ?>
                                    <i class="bi bi-alarm"></i>
                                    <?= date('H:i', strtotime($horaire['heure_ouverture'])) ?> - 
                                    <?= date('H:i', strtotime($horaire['heure_fermeture'])) ?>
                                <?php else: ?>
                                    <span class="text-danger">REPOS</span>
                                <?php endif; ?>
                            </div>

                            <div>
                                <?php if ($horaire['statut'] === 'ouvert'): ?>
                                    <span class="badge-statut bg-success text-white">OUVERT</span>
                                <?php else: ?>
                                    <span class="badge-statut bg-danger text-white">FERMÉ</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <p class="text-center mt-4 text-muted italic">
                    <i class="bi bi-info-circle"></i> Accès illimité pour les membres Premium.
                </p>
            </div>
        </div>
    </div>
</section>
    
    <!-- SECTION MACHINES -->
    <section id="machines" style="background: #f8f9fa;">
        <div class="container">
            <div class="section-title">
                <h2>
                    <i class="bi bi-gear"></i> Nos Équipements
                </h2>
                <p>Découvrez quelques-uns de nos équipements de pointe</p>
            </div>
            
            <?php if (!empty($machines)): ?>
                <div class="row">
                    <?php foreach ($machines as $machine): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card machine-card">
                                
                                <!-- Image -->
                                <?php if (!empty($machine['image'])): ?>
                                    <img src="<?= base_url('uploads/machines/' . $machine['image']) ?>" 
                                         class="card-img-top" 
                                         alt="<?= esc($machine['nom']) ?>"
                                         style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Corps -->
                                <div class="card-body">
                                    <h5 class="card-title"><?= esc($machine['nom']) ?></h5>
                                    
                                    <!-- Badges -->
                                    <div class="mb-2">
                                        <span class="badge bg-primary">
                                            <?php
                                            $categories = [
                                                'cardio' => 'Cardio',
                                                'musculation' => 'Musculation',
                                                'poids_libres' => 'Poids libres',
                                                'fonctionnel' => 'Fonctionnel'
                                            ];
                                            echo $categories[$machine['categorie']] ?? $machine['categorie'];
                                            ?>
                                        </span>
                                        
                                        <?php if (!empty($machine['difficulte'])): ?>
                                            <span class="badge bg-secondary">
                                                <?= esc(ucfirst($machine['difficulte'])) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Description -->
                                    <?php if (!empty($machine['description'])): ?>
                                        <p class="card-text text-muted">
                                            <?php 
                                            $desc = $machine['description'];
                                            echo esc(strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc);
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="<?= base_url('machines') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-grid"></i> Voir Tous les Équipements
                    </a>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">Aucun équipement à afficher pour le moment.</p>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- SECTION CONTACT -->
    <section id="contact">
        <div class="container">
            <div class="section-title">
                <h2>
                    <i class="bi bi-envelope"></i> Contactez-Nous
                </h2>
                <p>Une question ? N'hésitez pas à nous contacter !</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="contact-form">
                        
                        <!-- Formulaire de contact -->
                        <form action="<?= base_url('home/contact') ?>" method="post">
                            <?= csrf_field() ?>
                            
                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom" class="form-label">
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nom" 
                                       name="nom" 
                                       value="<?= old('nom') ?>"
                                       required>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email') ?>"
                                       required>
                            </div>
                            
                            <!-- Téléphone -->
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" 
                                       class="form-control" 
                                       id="telephone" 
                                       name="telephone" 
                                       value="<?= old('telephone') ?>">
                            </div>
                            
                            <!-- Message -->
                            <div class="mb-3">
                                <label for="message" class="form-label">
                                    Message <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="message" 
                                          name="message" 
                                          rows="5" 
                                          required><?= old('message') ?></textarea>
                            </div>
                            
                            <!-- Bouton -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-send"></i> Envoyer le Message
                                </button>
                            </div>
                            
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p class="mb-2">
                <i class="bi bi-geo-alt"></i> Rabat, Maroc
            </p>
            <p class="mb-2">
                <i class="bi bi-telephone"></i> +212 0669729845
                &nbsp;|&nbsp;
                <i class="bi bi-envelope"></i> contact@rabatfitness.ma
            </p>
            <hr style="border-color: rgba(255,255,255,0.2);">
            <p class="mb-0">
                &copy; <?= date('Y') ?> RabatFitness. Tous droits réservés.
            </p>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>