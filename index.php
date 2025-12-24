<?php
/**
 * Point d'entrée principal de TUNZA UI (Backend For Frontend).
 * Ce fichier gère le routage et l'affichage pour l'interface utilisateur.
 * Utilise Bootstrap pour le frontend et fait des appels API vers tunza-api.
 */

session_start();

// Configuration de base
define('API_BASE_URL', 'http://localhost:8080/api/v1'); // URL de tunza-api
define('TENANT_ID', 1); // TODO: Récupérer depuis session utilisateur

// Vérification de l'authentification
if (!isset($_SESSION['token']) && $_GET['page'] !== 'login') {
    header('Location: index.php?page=login');
    exit;
}

// Routage simple basé sur $_GET['page']
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'login':
        require 'public/login.php';
        break;
    case 'patients':
        require 'public/patients.php';
        break;
    case 'consultations':
        require 'public/consultations.php';
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    case 'dashboard':
    default:
        require 'public/dashboard.php';
        break;
}
?>
