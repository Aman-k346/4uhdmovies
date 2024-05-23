let header = document.querySelector('header');

window.addEventListener('scroll', () => {
    header.classList.toggle('shadow', window.scrollY > 0);
});

let menu = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

menu.onclick = () => {
    menu.classList.toggle('bx-x');
    navbar.classList.toggle('active');
}

window.onscroll = () => {
    menu.classList.remove('bx-x');
    navbar.classList.remove('active');
}

// Search Bar Functionality
document.getElementById("searchBtn").addEventListener("click", function () {
    searchMovies();
});

document.getElementById("searchInput").addEventListener("input", function () {
    searchMovies();
});

function displayDefaultBoxes() {
    // Display only the first 6 boxes by default
    var allBoxes = document.querySelectorAll('.box');
    allBoxes.forEach(function (box, index) {
        box.style.display = (index < 10) ? 'block' : 'none';
    });
}

function searchMovies() {
    var searchTerm = document.getElementById("searchInput").value.toLowerCase();
    var movies = document.querySelectorAll('.box h3');

    // Reset display for all boxes
    var allBoxes = document.querySelectorAll('.box');
    allBoxes.forEach(function (box, index) {
        // Display only the first 6 boxes by default
        box.style.display = (index < 10) ? 'block' : 'none';
    });

    // Filter and display boxes based on the search term
    if (searchTerm.trim() !== "") {
        var matchingResults = [];

        movies.forEach(function (movie, index) {
            var title = movie.textContent.toLowerCase();
            var box = movie.closest('.box');

            if (!title.includes(searchTerm)) {
                box.style.display = 'none';
            } else {
                matchingResults.push(box);
            }
        });

        // Display all matching results when searching
        matchingResults.forEach(function (box) {
            box.style.display = 'block';
        });

        // Check if no matching results were found
        if (matchingResults.length === 0) {
            // Display a message when no match is found
            document.getElementById("noMatchMessage").style.display = 'block';
        } else {
            // Hide the no match message if there are matching results
            document.getElementById("noMatchMessage").style.display = 'none';
        }
    }
}

// Call the function when the page loads
document.addEventListener("DOMContentLoaded", function () {
    displayDefaultBoxes();
});



// Select all social sharing buttons
const shareButtons = document.querySelectorAll('.share-btn');

// Add click event listeners to each button
shareButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Get the platform from the button's data-platform attribute
        const platform = button.dataset.platform;
        
        // Perform the appropriate action based on the selected platform
        switch (platform) {
            case 'facebook':
                shareOnFacebook();
                break;
            case 'twitter':
                shareOnTwitter();
                break;
            case 'whatsapp':
                shareOnWhatsApp();
                break;
            default:
                // Handle unsupported platform
                console.error('Unsupported platform');
        }
    });
});

// Share on Facebook
document.querySelector('.share-btn[data-platform="facebook"]').addEventListener('click', () => {
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`, '_blank');
});

// Share on Twitter
document.querySelector('.share-btn[data-platform="twitter"]').addEventListener('click', () => {
    window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(window.location.href)}&text=Check out this awesome content!`, '_blank');
});

// Share on WhatsApp
document.querySelector('.share-btn[data-platform="whatsapp"]').addEventListener('click', () => {
    window.open(`https://api.whatsapp.com/send?text=Check out this awesome content! ${encodeURIComponent(window.location.href)}`, '_blank');
});


// Share on Facebook
document.querySelector('.share-btn[data-platform="facebook"]').addEventListener('click', () => {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            text: 'Check out this awesome content!',
            url: window.location.href
        }).then(() => console.log('Successful share')).catch(error => console.log('Error sharing:', error));
    }
});

// Share on Twitter
document.querySelector('.share-btn[data-platform="twitter"]').addEventListener('click', () => {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            text: 'Check out this awesome content!',
            url: window.location.href
        }).then(() => console.log('Successful share')).catch(error => console.log('Error sharing:', error));
    }
});

// Share on WhatsApp
document.querySelector('.share-btn[data-platform="whatsapp"]').addEventListener('click', () => {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            text: 'Check out this awesome content!',
            url: window.location.href
        }).then(() => console.log('Successful share')).catch(error => console.log('Error sharing:', error));
    }
});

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

