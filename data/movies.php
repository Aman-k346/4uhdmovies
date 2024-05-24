<?php

require_once 'connection.php';
/**
 * Retrieves a list of movies from the database.
 *
 * @param PDO $pdo The PDO object representing the database connection.
 * @param int $limit The maximum number of rows to retrieve. Defaults to null (retrieve all rows).
 * @return array An array of associative arrays representing the movies. Each array contains the following keys:
 * @throws None
 * @return array An empty array if no movies are found.
 * 
 * @example
 * getMovies($pdo, 1);
 */
function getMovies($pdo, $limit = null)
{
    $limitClause = ($limit !== null) ? "LIMIT $limit" : "";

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
                m.MovieID
            $limitClause";

    $stmt = $pdo->query($sql);

    if ($stmt) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return []; // Return an empty array if no movies found
    }
}