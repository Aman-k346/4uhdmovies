let header = document.querySelector('header');

window.addEventListener('scroll', () =>{
    header.classList.toggle('shadow', window.scrollY > 0);
});

let menu = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

menu.onclick = () =>{
    menu.classList.toggle('bx-x');
    navbar.classList.toggle('active');
}
window.onscroll = () =>{
    menu.classList.remove('bx-x');
    navbar.classList.remove('active');
}

window.addEventListener('load', function() {
    setTimeout(function() {
        document.getElementById('preloader').style.display = 'none';
    }, 2000); // 2000 milliseconds = 2 seconds
});


// working of swiper
var swiper = new Swiper(".home", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
var swiper = new Swiper(".coming-container", {
    spaceBetween: 20,
    loop: true,
    centeredSlides: true,
    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },
    breakpoints: {
        0: {
            slidesPerView: 2,
        },
        568: {
            slidesPerView: 3,
        },
        768: {
            slidesPerView: 4,
        },
        968: {
            slidesPerView: 5,
        },

    }
  });

 // Search Bar Functionality
document.getElementById("searchBtn").addEventListener("click", function () {
    searchMovies();
    goToMatchingResult();
});

document.getElementById("searchInput").addEventListener("input", function (event) {
    // Trigger search on every input change (e.g., typing)
    searchMovies();

    // Check if the pressed key is "Enter"
    if (event.key === "Enter") {
        goToMatchingResult();
    }
});

function searchMovies() {
    var searchTerm = document.getElementById("searchInput").value.toLowerCase();

    // Reset display and styling for all boxes
    var allBoxes = document.querySelectorAll('.box');
    allBoxes.forEach(function (box) {
        box.style.display = 'block';
        box.innerHTML = box.innerHTML.replace(/<span class="highlight">|<\/span>/g, '');
    });

    // Filter and display boxes based on the search term
    if (searchTerm.trim() !== "") {
        var movies = document.querySelectorAll('.box h3');
        movies.forEach(function (movie) {
            var title = movie.textContent.toLowerCase();
            var box = movie.closest('.box');

            if (!title.includes(searchTerm)) {
                box.style.display = 'none';
            } else {
                // Highlight matching text
                var highlightedTitle = title.replace(new RegExp(searchTerm, 'gi'), function (match) {
                    return '<span class="highlight">' + match + '</span>';
                });
                movie.innerHTML = highlightedTitle;
            }
        });
    }
}

function goToMatchingResult() {
    var searchTerm = document.getElementById("searchInput").value.toLowerCase();
    var movies = document.querySelectorAll('.box h3');

    // Find the first fully matched result
    for (var i = 0; i < movies.length; i++) {
        var title = movies[i].textContent.toLowerCase();
        var box = movies[i].closest('.box');

        if (title === searchTerm) {
            // Scroll to the fully matched result
            box.scrollIntoView({ behavior: 'smooth' });
            return; // Exit the loop once a match is found
        }
    }

    // If no fully matched result is found, scroll to the first partial match
    var matchingResults = [];
    movies.forEach(function (movie) {
        var title = movie.textContent.toLowerCase();
        var box = movie.closest('.box');

        if (title.includes(searchTerm)) {
            matchingResults.push(box);
        }
    });

    // Scroll to the first partial matching result
    if (matchingResults.length > 0) {
        matchingResults[0].scrollIntoView({ behavior: 'smooth' });
    }
}



//   //  taking to result
//   // Search Bar Functionality
//   document.getElementById("searchBtn").addEventListener("click", function () {
//     searchMovies();
//   });
  
//   document.getElementById("searchInput").addEventListener("input", function () {
//     searchMovies();
//   });
  
//   function searchMovies() {
//     var searchTerm = document.getElementById("searchInput").value.toLowerCase();
//     var movies = document.querySelectorAll('.box h3');
  
//     // Reset display for all boxes
//     var allBoxes = document.querySelectorAll('.box');
//     allBoxes.forEach(function (box) {
//         box.style.display = 'block';
//     });
  
//     // Filter and display boxes based on the search term
//     if (searchTerm.trim() !== "") {
//         var matchingResults = [];
  
//         movies.forEach(function (movie) {
//             var title = movie.textContent.toLowerCase();
//             var box = movie.closest('.box');
  
//             if (!title.includes(searchTerm)) {
//                 box.style.display = 'none';
//             } else {
//                 matchingResults.push(box);
//             }
//         });
  
//         // Scroll to the first matching result
//         if (matchingResults.length > 0) {
//             matchingResults[0].scrollIntoView({ behavior: 'smooth' });
//         }
//     }
//   }
  
  


// // Smooth scrolling for navigation links
// document.querySelectorAll('header .navbar a').forEach(anchor => {
//     anchor.addEventListener('click', function(e) {
//         e.preventDefault();

//         const sectionId = this.getAttribute('href').substring(1);
//         const targetSection = document.getElementById(sectionId);

//         targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
//     });
// });

// Close Navbar when Clicked Outside
document.addEventListener('click', function(event) {
    const navbar = document.querySelector('.navbar');
    const menu = document.querySelector('#menu-icon');

    // Close navbar if the clicked element is not part of the navbar or menu icon
    if (!navbar.contains(event.target) && event.target !== menu) {
        menu.classList.remove('bx-x');
        navbar.classList.remove('active');
    }
});

// Back to Top Button Functionality
document.addEventListener('DOMContentLoaded', function () {
    var btnTop = document.querySelector('.btn-top');

    window.addEventListener('scroll', function () {
        if (window.pageYOffset > 300) {
            btnTop.classList.add('show');
        } else {
            btnTop.classList.remove('show');
        }
    });

    btnTop.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});





