<?php
/**
 * Hero Section
 * Page : Home
 *
 * This section displays the home page hero section 
 */
require_once 'data/movies.php'
?>


<section class="home swiper" id="home">
    <div class="swiper-wrapper">
        <!-- slide1 -->
        <div class="swiper-slide container">
            <img class="home1" src="/pics/salaar home.png" alt="">
            <div class="home-text">
                <span>South</span>
                <h1>Salaar <br>Part 1 – Ceasefire</h1>
                <a href="/download/salaar.html" class="btn">Watch Now</a>
                <a href="/download/salaar.html" class="play">
                    <i class='bx bx-download'></i>
                </a>
            </div>
        </div>
        <!-- slide2 -->
        <div class="swiper-slide container">
            <img class="home2" src="/pics/aquamanhome.png" alt="">
            <div class="home-text">
                <span>Marvel Universe</span>
                <h1>Aquaman: <br>The last Kingdom</h1>
                <a href="/download/aquaman2.html" class="btn">Watch Now</a>
                <a href="/download/aquaman2.html" class="play">
                    <i class='bx bx-download'></i>
                </a>
            </div>
        </div>
        <!-- slide3 -->
        <div class="swiper-slide container">
            <img class="home3" src="/pics/hanuman home.png" alt="">
            <div class="home-text">
                <span>South</span>
                <h1>Hanu Man<br></h1>
                <a href="/download/hanuman.html" class="btn">Watch Now</a>
                <a href="/download/hanuman.html" class="play">
                    <i class='bx bx-download'></i>
                </a>
            </div>
        </div>
        <!-- slide4 -->
        <div class="swiper-slide container">
            <img class="home4" src="/pics/tiger 3 home.png" alt="">
            <div class="home-text">
                <span>Bollywood</span>
                <h1>Tiger3 <br></h1>
                <a href="/download/tiger3.html" class="btn">Watch Now</a>
                <a href="/download/tiger3.html" class="play">
                    <i class='bx bx-download'></i>
                </a>
            </div>
        </div>

    </div>
    <div class="swiper-pagination"></div>
</section>