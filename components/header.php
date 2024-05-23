<header>
    <a href="#home" class="logo">
        <img src="<?= constant('LOGO_JPEG') ?>" alt="4uHDmovies2 Logo">
        <?= constant('SITE_NAME') ?>
    </a>

    <div class="bx bx-menu" id="menu-icon"></div>
 

    <!-- menu  -->
    <ul class="navbar">
        <li><a href="#home" class="home-active">Home</a></li>
        <li class="movies-dropdown">
            <a class="movies-link">Movies <i class="bx bx-chevron-down"></i></a>
            <div class="movies-dropdown-content">
                <div class="movies-buttons">
                    <a href="/Hollywood/hollywood.html">Hollywood</a>
                    <a href="/Bollywood/bollywood.html">Bollywood</a>
                    <a href="/South/south.html">South</a>
                </div>
            </div>
        </li>



        <li><a href="#aboutme">Web Series</a></li>
        <li><a href="#coming">New & Popular</a></li>
        <li><a href="#aboutme">My List</a></li>

        <div class="searchbarinside">
            <div class="search-bar" id="searchBar">
                <input type="text" id="searchInput" placeholder="Search...">
                <button id="searchBtn"><i class="bx bx-search"></i></button>
            </div>
        </div>
    </ul>   
    
    <div class="Right">
        <div class="searchbaroutside">
            <div class="search-bar" id="searchBar">
                <input type="text" id="searchInput" placeholder="Search...">
                <button id="searchBtn"><i class="bx bx-search"></i></button>
            </div>
        </div>
        <a href="/form/form.html" class="btn">Log In</a>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.querySelector('.movies-dropdown');
            const dropdownContent = document.querySelector('.movies-dropdown-content');
            let timeout;

            dropdown.addEventListener('mouseenter', () => {
                clearTimeout(timeout);
                dropdownContent.style.display = 'flex';
            });

            dropdown.addEventListener('mouseleave', () => {
                timeout = setTimeout(() => {
                    dropdownContent.style.display = 'none';
                }, 250); // Change the delay as needed (250ms = 0.25 seconds)
            });
        });
    </script>
</header>