<?php
require_once 'connection.php';
require_once 'data/movies.php';
$movieDatabase = new MovieDatabase($pdo);
$trendingMovies = $movieDatabase->getMovies(trending: true);
?>

<!-- Movies -->
<div class="movies" id="movies">
    <h2 class="heading">Trending This Week</h2>
    <!-- Movies container -->
    <div class="movies-container">
        <?php foreach ($trendingMovies as $movie): ?>
            <!-- box -->
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo $movie['ThumbnailUrl']; ?>" alt="">
                </div>
                <h3><?php echo $movie['Title']; ?></h3>
                <span><?php echo $movie['Duration']; ?> | <?php echo $movie['Genre']; ?></span>
                <a href="/download/<?php echo $movie['MovieEmbedCode']; ?>.html" class="btn-d">Download</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>