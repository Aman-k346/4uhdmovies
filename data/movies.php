<?php

require_once 'connection.php';

function getMovies($pdo)
{
    $sql = "SELECT 
                m.MovieID, 
                m.Title, 
                m.Description, 
                m.TrailerEmbedCode, 
                m.MovieEmbedCode, 
                m.ThumbnailUrl, 
                m.Genre, 
                m.ReleaseYear, 
                m.Duration, 
                m.Rating, 
                GROUP_CONCAT(p.ImageURL) AS PreviewImages
            FROM 
                Movies m
            LEFT JOIN 
                PreviewImages p ON m.MovieID = p.MovieID
            GROUP BY 
                m.MovieID";

    $stmt = $pdo->query($sql);

    if ($stmt) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return []; // Return an empty array if no movies found
    }
}
