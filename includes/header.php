<?php
// Base URL dynamique
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

/**
 * On veut la racine du site (pas /pages)
 * Ex:
 *  - /tim-coach.com/index.php      => /tim-coach.com
 *  - /tim-coach.com/pages/a.php    => /tim-coach.com
 *  - /index.php                   => /
 */
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

// Si on est dans /pages, on remonte d’un cran
if (preg_match('#/pages$#', $scriptDir)) {
  $scriptDir = rtrim(dirname($scriptDir), '/');
}

$basePath = $scriptDir ? $scriptDir : '';
$baseUrl  = $scheme . '://' . $host . $basePath;
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TIM COACH — Team & Individual Management & Coaching</title>
  <meta name="description" content="Coaching, formation, team building, conférences et missions de consultation.">
  <!-- Favicons -->
  <link rel="icon" href="assets/favicon/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
  <link rel="manifest" href="assets/favicon/site.webmanifest">
  <meta name="theme-color" content="#6f3c97">


  <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES) ?>/">

  <link rel="stylesheet" href="assets/vendor/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/custom.css">

  
  <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">

<script defer src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</head>

<body>

<!-- HEADER / NAV -->
<nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-3" href="./">
      <img src="assets/img/logo-tim-coach.png" alt="TIMCOACH" height="64" class="brand-logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="./">Accueil</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'timcoach.php' ? 'active' : '' ?>" href="pages/timcoach.php">TIMCOACH</a></li>

        <li class="nav-item"><a class="nav-link <?= $currentPage === 'services.php' ? 'active' : '' ?>" href="pages/services.php">Services</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= $currentPage === 'expertises.php' ? 'active' : '' ?>" href="pages/expertises.php" data-bs-toggle="dropdown">
            Expertises
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="pages/coaching.php">Coaching</a></li>
            <li><a class="dropdown-item" href="pages/formations.php">Formation</a></li>
            <li><a class="dropdown-item" href="pages/team-building.php">Team building</a></li>
            <li><a class="dropdown-item" href="pages/conferences.php">Conférences</a></li>
            <li><a class="dropdown-item" href="pages/consultations.php">Consultation</a></li>
          </ul>
        </li>

        <li class="nav-item nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>"><a class="nav-link" href="pages/contact.php">Info & Contact</a></li>
        <li class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>"><a class="nav-link" href="pages/news.php">News</a></li>
        <li class="nav-item nav-link <?= $currentPage === 'blog.php' ? 'active' : '' ?>"><a class="nav-link" href="pages/blog.php">Blog</a></li>
      </ul>

      <div class="d-lg-flex ms-lg-3 mt-3 mt-lg-0 gap-2">
        <a class="btn btn-outline-dark btn-sm" href="pages/contact.php#rdv">Prendre rendez-vous</a>
        <a class="btn btn-primary btn-sm" href="pages/contact.php#contact">Demander un devis</a>
      </div>
    </div>
  </div>
</nav>
