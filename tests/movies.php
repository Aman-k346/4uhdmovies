<?php

require_once 'connection.php';
require_once 'data/movies.php';

$movieDatabase = new MovieDatabase($pdo);
// Test 1: Retrieve the first 10 movies
// $movies = $movieDatabase->getMovies(
//     10, // No limit
//     genre: 'Thril' // Filter out movies not in the specified genre
// );


// print_r($movies);

// Test 2: Retrieve a specific movie by its ID
$movieById = $movieDatabase->getMovie(2);
print_r($movieById);

// // Test 3: Retrieve a specific movie by its title
// $movieByTitle = $movieDatabase->getMovie('Bahubali');
// print_r($movieByTitle);

// // Test 4: Search for movies containing 'ad' in their titles or descriptions, filtering out hero movies
// $searchResults = $movieDatabase->searchMovies('ad', hero: false);
// print_r($searchResults);

// // Test 5: Search for action movies released in 2020 with a duration of 2h 30m, rating of 8.0/10 or higher,
// //         marked as trending, having at least 1,000,000 views, and featuring a hero
// $actionMovies2020 = $movieDatabase->searchMovies('action', 10, 'Action', 2020, '2h 30m', '8.0/10', true, 1000000, true);
// print_r($actionMovies2020);
