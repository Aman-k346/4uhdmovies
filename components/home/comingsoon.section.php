<?php
require_once 'connection.php';
require_once 'data/movies.php';
$movieDatabase = new MovieDatabase($pdo);

$comingSoonMovies = $movieDatabase->getComingSoon();
?>
<!-- coming -->
<section class="coming" id="coming">
    <style>
        #coming {
            padding: 0 !important;
        }
    </style>
    <h2 class="heading">Coming Soon</h2>
    <!-- coming container -->
    <div class="coming-container swiper">
        <div class="swiper-wrapper">
            <?php foreach ($comingSoonMovies as $movie): ?>
                <div class="swiper-slide box">
                    <div class="box-img">
                        <img src="<?= $movie['ThumbnailUrl']; ?>" alt="<?= $movie['Title']; ?>">
                    </div>
                    <h3><?= $movie['Title']; ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>