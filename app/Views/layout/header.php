<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre) ? $titre . ' - ' : '' ?>Salle de Sport</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- CSS personnalisé -->
    <style>
        /* === LAYOUT GÉNÉRAL === */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #2c3e50;
            color: #ecf0f1;
        }
        
        /* === SIDEBAR (MENU LATÉRAL) === */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #1a1a1a;
            padding: 20px 0;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            border-bottom: 1px solid #333;
            margin-bottom: 20px;
        }
        
        .sidebar .brand i {
            color: #3498db;
        }
        
        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #2c3e50;
            color: white;
            border-left-color: #3498db;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.2rem;
            width: 25px;
        }
        
        /* === TOP HEADER === */
        .top-header {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 60px;
            background: #34495e;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            z-index: 999;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .top-header .user-info {
            display: flex;
            align-items: center;
            color: white;
        }
        
        .top-header .dropdown-toggle {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .top-header .dropdown-toggle:hover {
            background: rgba(255,255,255,0.1);
        }
        
        /* === CONTENU PRINCIPAL === */
        .main-content {
            margin-left: 250px;
            margin-top: 60px;
            padding: 30px;
            min-height: calc(100vh - 60px - 60px);
        }
        
        /* === FOOTER === */
        .main-footer {
            margin-left: 250px;
            background: #1a1a1a;
            color: #bdc3c7;
            text-align: center;
            padding: 20px;
        }
        
        /* === CARTES === */
        .card {
            background: #34495e;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            color: white;
            margin-bottom: 20px;
        }
        
        .card-header {
            background: #2c3e50;
            border-bottom: 1px solid #1a1a1a;
            border-radius: 10px 10px 0 0 !important;
        }
        
        /* === TABLEAUX === */
        .table {
            color: white;
        }
        
        .table-dark {
            background: #2c3e50;
        }
        
        .table-hover tbody tr:hover {
            background: rgba(255,255,255,0.05);
        }
        
        /* === BOUTONS === */
        .btn-primary {
            background: #3498db;
            border-color: #3498db;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            border-color: #2980b9;
        }
        
        /* === ALERTS === */
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar .brand,
            .sidebar .nav-link span {
                display: none;
            }
            
            .sidebar .nav-link {
                justify-content: center;
            }
            
            .top-header,
            .main-content,
            .main-footer {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    
    <!-- SIDEBAR (Menu latéral) -->
    <div class="sidebar">
        <!-- Logo / Nom -->
        <div class="brand">
            <i class="bi bi-bicycle"></i> Salle de Sport
        </div>
        
        <!-- Navigation -->
        <nav>
            <a href="<?= base_url('admin/dashboard') ?>" class="nav-link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="<?= base_url('membres') ?>" class="nav-link">
                <i class="bi bi-people"></i>
                <span>Membres</span>
            </a>
            
            <a href="<?= base_url('horaires') ?>" class="nav-link">
                <i class="bi bi-clock"></i>
                <span>Horaires</span>
            </a>
            
            <a href="<?= base_url('machines') ?>" class="nav-link">
                <i class="bi bi-gear"></i>
                <span>Machines</span>
            </a>
            <a href="<?= base_url('abonnements') ?>" class="nav-link">
             <i class="bi bi-credit-card"></i>
             <span>Abonnements</span>
</a>
        </nav>
    </div>
    
    <!-- TOP HEADER -->
    <div class="top-header">
        <div class="user-info dropdown">
            <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i>
                <?= session()->get('admin_prenom') ?>
                <i class="bi bi-chevron-down ms-2"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text">
                        <strong><?= session()->get('admin_prenom') ?> <?= session()->get('admin_nom') ?></strong><br>
                        <small class="text-muted"><?= session()->get('admin_username') ?></small>
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?= base_url('/') ?>" target="_blank">
                        <i class="bi bi-eye"></i> Site public
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        
        <!-- Messages de succès -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Messages d'erreur -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Erreurs de validation -->
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Erreurs :</strong>
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Le contenu de chaque page sera inséré ici -->