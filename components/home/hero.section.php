<?php
require_once 'connection.php';
require_once 'data/movies.php';
$movieDatabase = new MovieDatabase($pdo);
$heroMovies = $movieDatabase->getMovies(hero: true);

/**
 * Hero Section
 * Page : Home
 *
 * This section displays the home page hero section 
 */
?>

<section class="home swiper" id="home">
    <div class="swiper-wrapper">
        <?php foreach ($heroMovies as $movie): ?>
        <div class="swiper-slide container">
            <img class="home1" src="<?= $movie['ThumbnailUrl']; ?>" alt="">
            <div class="home-text">
                <span><?= $movie['Genre']; ?></span>
                <h1><?= $movie['Title']; ?></h1>
                <a href="movies/<?= $movie['Title']; ?>" class="btn">Watch Now</a>
                <a href="movies/<?= $movie['Title']; ?>" class="play">
                    <i class='bx bx-download'></i>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
</section>
