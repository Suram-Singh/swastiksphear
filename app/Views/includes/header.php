<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Meta Tags -->
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($description) ?>">
    
    <!-- favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon/favicon-96x96.png') ?>" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon/favicon.svg') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/favicon/apple-touch-icon.png') ?>">

    <!-- bootstrap min css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <!-- font awesome min css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
    <!-- magnific css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/magnific-popup.css') ?>">
    <!-- aos css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/aos.css') ?>">
    <!-- slick theme css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/slick-theme.css') ?>">
    <!-- slick css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/slick.css') ?>">
    <!-- style css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=2.0') ?>">
</head>

<body>

    <div class="main-wrapper">
        <!-- header start -->
        <header class="header-area header-box">
            <div class="container wide">
                <div class="header-inn d-flex align-items-lg-center justify-content-between">
                    <div class="header-left d-flex align-items-lg-center ">
                        <a href="<?= base_url() ?>" class="site-logo" style="display: flex; align-items: center; text-decoration: none;">
                            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Swastik Speech & Hearing Clinic" style="height: 70px; width: auto; max-width: 250px; display: block; object-fit: contain;">
                        </a>
                        <div class="mainmenu">
                            <nav id="menu">
                                <ul class="menu-list">
                                    <?php foreach ($menu as $item): ?>
                                        <?php 
                                            $isActive = false;
                                            if (isset($item['slug']) && $item['slug'] === '/' && $active_slug === '/') {
                                                $isActive = true;
                                            } elseif (isset($item['slug']) && $item['slug'] === $active_slug) {
                                                $isActive = true;
                                            } elseif (isset($item['children'])) {
                                                foreach ($item['children'] as $child) {
                                                    if ($child['slug'] === $active_slug) {
                                                        $isActive = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        ?>
                                        <li class="<?= $isActive ? 'active' : '' ?>">
                                            <?php if (isset($item['children'])): ?>
                                                <a href="javascript:;"><?= esc($item['title']) ?></a>
                                                <ul>
                                                    <?php foreach ($item['children'] as $child): ?>
                                                        <li class="<?= $active_slug === $child['slug'] ? 'active' : '' ?>">
                                                            <a href="<?= base_url($child['slug']) ?>"><?= esc($child['title']) ?></a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php else: ?>
                                                <a href="<?= $item['slug'] === '/' ? base_url() : base_url($item['slug']) ?>"><?= esc($item['title']) ?></a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="mobile-btn d-lg-none">
                                    <a href="https://mobileapps.setmore.com/mobile" target="_blank" class="btn btn-primary">Book Appointment</a>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex align-items-lg-center justify-content-end">
                        <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" class="phone-call">
                            <em class="fa fa-phone"></em>
                            <?= esc(explode(',', $contact['phone'])[0]) ?>
                        </a>
                        <div class="d-none d-lg-block">
                            <a href="https://mobileapps.setmore.com/mobile" target="_blank" class="btn btn-primary">Book Appointment</a>
                        </div>
                        <div id="menu-toggle">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- header end -->
