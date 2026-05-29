<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<?php 
require_once("dados.php"); 
require_once("contents/servicos.php");
$json = (isset($url_json)) ? get_materias($url_json) : NULL; 
$json_ler = (isset($url_json_ler)) ? get_materias($url_json_ler) : NULL; 
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escritorio; ?> - <?= $titulo_pagina; ?></title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- FAVICON -->
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon">

    <!-- SEO META TAGS -->
    <meta property="og:title" content="<?= $titulo_pagina; ?>" />
    <meta property="og:description" content="<?= $descricao_pagina; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= $escritorio; ?>" />
    <meta property="og:image" content="<?= base_url('assets/images/og-img.jpg') ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="600">
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta http-equiv="content-language" content="pt-BR" />
    <meta name="author" content="<?= $escritorio; ?>" />
    <meta name="contact" content="<?= $email; ?>" />
    <meta name="copyright" content="Copyright (c) <?= date("Y"); ?> - <?= $escritorio; ?>." />
    <meta name="description" content="<?= $descricao; ?>" />
    <meta name="keywords" content="<?= $keywords; ?>" />
    <meta name="resource-type" content="website" />

    <!-- ARQUIVOS CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/jquery-confirm.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/aos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/swiper-bundle.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.min.css?v=' . time()) ?>">

    <!-- ARQUIVOS JS -->
    <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer> </script>
    
</head>
<body>

    <!-- LIGHT/DARK THEME TOGGLER -->
    <div class="container-toggle">
        <button class="btn-toggle rounded-pill" id="theme-toggle" aria-label="Alterar tema">
            <i class="fa-regular fa-moon"></i>
            <i class="fa-regular fa-sun"></i>
            <span></span>
        </button>
    </div>

    <!-- HEADER / NAVIGATION (FUSION SAAS STYLE) -->
    <header class="py-3">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light glass-panel navbar-container">
                <div class="container-fluid p-0">
                    <!-- Brand Logo -->
                    <a class="navbar-brand d-flex align-items-center m-0" href="<?= base_url() ?>" target="_self">
                        <img src="<?= base_url('assets/images/logo.png') ?>" alt="<?= $escritorio; ?>" class="navbar-logo" style="max-height: 40px; width: auto;">
                    </a>
                    
                    <!-- Mobile Toggler -->
                    <button class="btn btn-open d-lg-none rounded-pill px-3 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    
                    <!-- Navbar Links -->
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto align-items-lg-center mt-3 mt-lg-0">
                            <li class="nav-item">
                                <a href="<?= base_url() ?>" target="_self" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('sobre') ?>" target="_self" class="nav-link">Institucional</a>
                            </li>
                            
                            <!-- Dropdown de Serviços Dinâmico -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Serviços
                                </a>
                                <ul class="dropdown-menu">
                                    <?php foreach($servicos as $s): ?>
                                        <li>
                                            <a href="<?= base_url($s['link']); ?>" target="_self" class="dropdown-item">
                                                <?= $s['titulo']; ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            
                            <li class="nav-item">
                                <a href="https://sitecontabil.com.br/periodicos/sitecontabil/webmagazine" target="_blank" class="nav-link">Informativo</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('contato') ?>" target="_self" class="nav-link">Contato</a>
                            </li>
                            <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                                <a href="<?= whatsapp('Olá, gostaria de agendar uma consultoria contábil!') ?>" target="_blank" class="btn btn-cta-nav">
                                    <i class="fa-solid fa-handshake me-2"></i>Consultoria
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>