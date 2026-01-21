<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ====================================
// ROUTES PUBLIQUES (ACCESSIBLES À TOUS)
// ====================================

// Page d'accueil publique
$routes->get('/', 'Home::index');

// Formulaire de contact
$routes->post('home/contact', 'Home::contact');

// Routes d'authentification (login/logout)
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/connexion', 'Auth::connexion');
$routes->get('auth/logout', 'Auth::logout');


// ====================================
// ROUTES ADMIN PROTÉGÉES (NÉCESSITENT CONNEXION)
// ====================================

// Toutes ces routes sont protégées par le filtre 'auth'
// Si l'utilisateur n'est pas connecté, il sera redirigé vers la page de login
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // ====================================
    // DASHBOARD ADMIN
    // ====================================
    $routes->get('admin/dashboard', 'Admin::dashboard');
    
    
    // ====================================
    // ROUTES POUR LES MEMBRES
    // ====================================
    
    // Afficher la liste des membres
    $routes->get('membres', 'Membres::index');
    
    // Afficher le formulaire pour ajouter un membre
    $routes->get('membres/nouveau', 'Membres::nouveau');
    
    // Traiter le formulaire d'ajout
    $routes->post('membres/creer', 'Membres::creer');
    
    // Afficher les détails d'un membre
    $routes->get('membres/voir/(:num)', 'Membres::voir/$1');
    
    // Afficher le formulaire de modification
    $routes->get('membres/modifier/(:num)', 'Membres::modifier/$1');
    
    // Traiter le formulaire de modification
    $routes->post('membres/update/(:num)', 'Membres::update/$1');
    
    // Supprimer un membre
    $routes->get('membres/supprimer/(:num)', 'Membres::supprimer/$1');
    
    
    // ====================================
    // ROUTES POUR LES HORAIRES
    // ====================================
    
    // Afficher les horaires
    $routes->get('horaires', 'Horaires::index');
    
    // Afficher le formulaire de modification d'un horaire
    $routes->get('horaires/modifier/(:num)', 'Horaires::modifier/$1');
    
    // Traiter le formulaire de modification
    $routes->post('horaires/update/(:num)', 'Horaires::update/$1');
    
    // Changer le statut ouvert/fermé d'un jour
    $routes->get('horaires/toggleStatut/(:num)', 'Horaires::toggleStatut/$1');
    
    
    // ====================================
    // ROUTES POUR LES MACHINES
    // ====================================
    
    // Afficher la liste des machines
    $routes->get('machines', 'Machines::index');
    
    // Afficher le formulaire pour ajouter une machine
    $routes->get('machines/nouveau', 'Machines::nouveau');
    
    // Traiter le formulaire d'ajout
    $routes->post('machines/creer', 'Machines::creer');
    
    // Afficher les détails d'une machine
    $routes->get('machines/voir/(:num)', 'Machines::voir/$1');
    
    // Afficher le formulaire de modification
    $routes->get('machines/modifier/(:num)', 'Machines::modifier/$1');
    
    // Traiter le formulaire de modification
    $routes->post('machines/update/(:num)', 'Machines::update/$1');
    
    // Supprimer une machine
    $routes->get('machines/supprimer/(:num)', 'Machines::supprimer/$1');
    
    // Changer la disponibilité d'une machine
    $routes->get('machines/toggleDisponibilite/(:num)', 'Machines::toggleDisponibilite/$1');
    
});
// Routes pour les abonnements
$routes->get('abonnements', 'Abonnements::index');
$routes->get('abonnements/nouveau', 'Abonnements::nouveau');
$routes->post('abonnements/creer', 'Abonnements::creer');
$routes->get('abonnements/voir/(:num)', 'Abonnements::voir/$1');
$routes->get('abonnements/modifier/(:num)', 'Abonnements::modifier/$1');
$routes->post('abonnements/update/(:num)', 'Abonnements::update/$1');
$routes->get('abonnements/supprimer/(:num)', 'Abonnements::supprimer/$1');
$routes->get('abonnements/annuler/(:num)', 'Abonnements::annuler/$1');