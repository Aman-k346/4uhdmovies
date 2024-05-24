CREATE DATABASE IF NOT EXISTS 4uhdmovies;

USE 4uhdmovies;

CREATE TABLE IF NOT EXISTS Movies (
    MovieID INT AUTO_INCREMENT PRIMARY KEY,
    Title TEXT NOT NULL,
    Description TEXT NOT NULL,
    TrailerEmbedCode TEXT,
    MovieEmbedCode TEXT,
    ThumbnailUrl TEXT,
    Genre TEXT,
    ReleaseYear YEAR,
    Duration VARCHAR(50),
    Rating VARCHAR(10),
    Trending BOOLEAN,
    Views INT DEFAULT 0,
    Favorites INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS PreviewImages (
    ImageID INT AUTO_INCREMENT PRIMARY KEY,
    MovieID INT,
    ImageURL TEXT,
    FOREIGN KEY (MovieID) REFERENCES Movies(MovieID)
);

CREATE TABLE IF NOT EXISTS coming_soon (
    MovieID INT AUTO_INCREMENT PRIMARY KEY,
    Title TEXT NOT NULL,
    Description TEXT NOT NULL,
    TrailerEmbedCode TEXT,
    ThumbnailUrl TEXT,
    Genre TEXT,
    ReleaseDate DATE
);



-- Inserting data into Movies table
INSERT INTO Movies (Title, Description, TrailerEmbedCode, MovieEmbedCode, ThumbnailUrl, Genre, ReleaseYear, Duration, Rating)
VALUES 
    ('Bahubali', 'An epic historical film directed by S. S. Rajamouli, featuring the story of two brothers fighting for an ancient kingdom.', 
     '<iframe width="560" height="315" src="https://www.youtube.com/embed/651YKqLjNR8?si=n8w68LGNy0Nf7Jvx" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>', 
     'https://example.com/movies/bahubali', 
     'https://m.media-amazon.com/images/M/MV5BMjNhM2UxMTEtYTgzNi00YmM0LWI5ZTAtMmZjYjM1NDIwMTgxXkEyXkFqcGdeQXVyODIwMDI1NjM@._V1_FMjpg_UX1129_.jpg', 
     'Action, Drama', 2015, '2h 39m', '8.1/10'),
     
    ('Adipurush', 'A modern adaptation of the Indian epic Ramayana which follows the exiled prince Raghav\'s journey to rescue his wife Janaki from the raakshash king Lankesh.', 
     '<iframe width="560" height="315" src="https://www.youtube.com/embed/scNmYjoR-qM?si=iAG2tHH9eiNh2EBz" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>', 
     'https://example.com/movies/adipurush', 
     'https://m.media-amazon.com/images/M/MV5BMTIwZWI0Y2YtZGJhZC00MjU4LTliZTUtODVjZjk4Y2FlYzI1XkEyXkFqcGdeQXVyMTE0MTY2Mzk2._V1_FMjpg_UX1080_.jpg', 
     'Sci-Fi, Thriller', 2010, '2h 28m', '8.8/10');

-- Inserting data into PreviewImages table for Bahubali
INSERT INTO PreviewImages (MovieID, ImageURL)
VALUES 
    ((SELECT MovieID FROM Movies WHERE Title = 'Bahubali'), 'https://m.media-amazon.com/images/M/MV5BNWQ1MzI0ZWYtNDdiNi00YzNmLWFmOWQtM2UyMWM5ZmYyYzg5XkEyXkFqcGdeQXVyODIwMDI1NjM@._V1_FMjpg_UX640_.jpg'),
    ((SELECT MovieID FROM Movies WHERE Title = 'Bahubali'), 'https://m.media-amazon.com/images/M/MV5BNWQ1MzI0ZWYtNDdiNi00YzNmLWFmOWQtM2UyMWM5ZmYyYzg5XkEyXkFqcGdeQXVyODIwMDI1NjM@._V1_FMjpg_UX640_.jpg'),
    ((SELECT MovieID FROM Movies WHERE Title = 'Bahubali'), 'https://m.media-amazon.com/images/M/MV5BNWQ1MzI0ZWYtNDdiNi00YzNmLWFmOWQtM2UyMWM5ZmYyYzg5XkEyXkFqcGdeQXVyODIwMDI1NjM@._V1_FMjpg_UX640_.jpg');

-- Inserting data into PreviewImages table for Adipurush
INSERT INTO PreviewImages (MovieID, ImageURL)
VALUES 
    ((SELECT MovieID FROM Movies WHERE Title = 'Adipurush'), 'https://static.toiimg.com/thumb/resizemode-4,width-1280,height-720,msid-100400095/100400095.jpg'),
    ((SELECT MovieID FROM Movies WHERE Title = 'Adipurush'), 'https://images.moneycontrol.com/static-mcnews/2023/06/Adipurush-1.jpg?impolicy=website&width=1600&height=900'),
    ((SELECT MovieID FROM Movies WHERE Title = 'Adipurush'), 'https://c.ndtvimg.com/2022-10/n3ff59j8_adipurush-poster-large_625x300_04_October_22.jpg');
