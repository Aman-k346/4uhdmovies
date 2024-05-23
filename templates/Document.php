<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= constant('SITE_TITLE'); ?></title>
    <meta name="description" content="<?= constant('SITE_DESCRIPTION'); ?>">
    <meta name="keywords" content="<?= constant('SITE_KEYWORDS'); ?>">
    <meta name="author" content="<?= constant('SITE_AUTHOR'); ?>">
    <meta name="language" content="<?= constant('SITE_LANGUAGE'); ?>">
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "WebSite",
      "name": "4uHDMovies",
      "alternateName" : ["4uHDMovies", "HD Movies", "Movies 4U","for you movies","hdmovies2","movie4u"],
      "url": "https://4uhdmovies.site/",
      "potentialAction": {
        "@type": "SearchAction",
        "target": {
          "@type": "EntryPoint",
          "urlTemplate": "https://4uhdmovies.site/?s={search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    <!-- Google Analytics tracking code -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6WX1HS0G6W"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-6WX1HS0G6W');
    </script>

    <?php
    if (function_exists('customHead')) {
        customHead();
    }
    ?>
</head>

<body>

    <?php
    require_once 'components/header.php';
    if (function_exists('customBody')) {

        customBody();
    }

    ?>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="/assets/js/main.js"></script>

</body>

</html>