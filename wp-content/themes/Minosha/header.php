<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php wp_title('|', true, 'right'); ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo of_get_option('uploader_favicon'); ?>" type="image/x-icon" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <!-- Fonts -->
    <link rel="preload"
        href="<?php echo get_template_directory_uri(); ?>/fonts/NeueHaasUnica-Light.ttf"
        as="font"
        type="font/ttf"
        crossorigin>

    <link rel="preload"
        href="<?php echo get_template_directory_uri(); ?>/fonts/NeueHaasUnica-Regular.ttf"
        as="font"
        type="font/ttf"
        crossorigin>

    <link rel="preload"
        href="<?php echo get_template_directory_uri(); ?>/fonts/NeueHaasUnica-Medium.ttf"
        as="font"
        type="font/ttf"
        crossorigin>

    <link rel="preload"
        href="<?php echo get_template_directory_uri(); ?>/fonts/NeueHaasUnica-Bold.ttf"
        as="font"
        type="font/ttf"
        crossorigin>

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css?v=<?php echo time(); ?>">

    <!-- WordPress Head -->
    <?php wp_head(); ?>

    <!-- YouTube API -->
    <script src="https://www.youtube.com/iframe_api"></script>

    <!-- Fix Layout Shift -->
    <style>
        body {
            overflow-x: hidden;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .navbar {
            z-index: 9999;
        }
    </style>

    <!-- Remove Empty Div Script -->
    <!--
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let divc = document.querySelectorAll('div[style]');
        for (let i = 0, len = divc.length; i < len; i++) {
            let actdisplay = window.getComputedStyle(divc[i], null).display;
            let actclear = window.getComputedStyle(divc[i], null).clear;

            if (actdisplay == 'block' && actclear == 'both') {
                divc[i].remove();
            }
        }
    });
    </script>
    -->

    <!-- Schema -->
    <script type='application/ld+json'>
    {
      "@context": "http://schema.org",
      "@type": "WebSite",
      "name": "Minosha",
      "url": "https://www.minosha.in/"
    }
    </script>

    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){
            w[l]=w[l]||[];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event:'gtm.js'
            });

            var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),
                dl=l!='dataLayer' ? '&l='+l : '';

            j.async=true;
            j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;

            f.parentNode.insertBefore(j,f);

        })(window,document,'script','dataLayer','GTM-PD7L5NP');
    </script>

</head>

<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe
        src="https://www.googletagmanager.com/ns.html?id=GTM-PD7L5NP"
        height="0"
        width="0"
        style="display:none;visibility:hidden">
    </iframe>
</noscript>

<header id="navbar">

    <div class="container">

        <?php if (is_front_page() || is_home()) { ?>
            <nav class="navbar navbar-expand-lg navbar-light fixed-top minosha-front">
        <?php } else { ?>
            <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <?php } ?>

            <div class="container">

                <!-- Logo -->
                <a
                    href="<?php echo esc_url(site_url('/')); ?>"
                    class="navbar-brand">

                    <img
                        src="<?php echo of_get_option('uploader_left'); ?>"
                        alt="Minosha Logo">
                </a>

                <!-- Mobile Toggle -->
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#Minosha"
                    aria-controls="Minosha"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse justify-content-evenly" id="Minosha">

                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'depth'          => 2,
                        'menu_class'     => 'navbar-nav mb-2 align-items-center mb-lg-0',
                        'add_li_class'   => 'nav-item',
                    ));
                    ?>

                    <!-- Icons -->
                    <ul class="nav-item navbar-nav align-items-center nav-icon-custom">

                        <li class="nav-item nav-pop">
                            <a class="nav-link"
                               href="https://support.minosha.in/"
                               target="_blank">

                                <i class="fa-solid fa-circle-user"></i>
                            </a>
                        </li>

                        <li class="nav-item nav-pop">
                            <a class="nav-link"
                               href="<?php echo esc_url(site_url('/')); ?>office-location/">

                                <i class="fa-solid fa-location-dot"></i>
                            </a>
                        </li>

                        <!-- Search -->
                        <li class="nav-item position-relative">

                            <a class="nav-link location-search nav-pop">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </a>

                            <div class="togglesearch" id="search-box-div">
                                <?php echo do_shortcode("[wpas id=1]"); ?>
                            </div>

                        </li>

                        <!-- Right Logo -->
                        <li class="nav-item">
                            <a href="<?php echo esc_url(site_url('/')); ?>"
                               class="nav-link">

                                <img
                                    src="<?php echo of_get_option('uploader_right'); ?>"
                                    alt="Minosha Tagline">
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>

    </div>

</header>