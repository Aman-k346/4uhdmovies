<?php
class MovieDatabase
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retrieves a list of movies from the database.
     *
     * @param int|null $limit The maximum number of rows to retrieve. Defaults to null (retrieve all rows).
     * @param string|null $genre Filter movies by genre. Defaults to null (no genre filter).
     * @param int|null $releaseYear Filter movies by release year. Defaults to null (no release year filter).
     * @param string|null $duration Filter movies by duration. Defaults to null (no duration filter).
     * @param string|null $rating Filter movies by rating. Defaults to null (no rating filter).
     * @param bool|null $trending Filter movies by trending status. Defaults to null (no trending filter).
     * @param int|null $views Filter movies by views. Defaults to null (no views filter).
     * @param bool|null $hero Filter movies by hero status. Defaults to null (no hero filter).
     * @return array An array of associative arrays representing the movies.
     */
    public function getMovies($limit = null, $genre = null, $releaseYear = null, $duration = null, $rating = null, $trending = null, $views = null, $hero = null)
    {
        try {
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
                    m.Trending,
                    m.Views,
                    m.Favorites
                FROM 
                    Movies m
                WHERE 1=1 ";

            // Add filters
            if ($genre !== null) {
                $sql .= "AND m.Genre LIKE :genre ";
                $genre = '%' . $genre . '%';
            }
            if ($releaseYear !== null) {
                $sql .= "AND m.ReleaseYear = :releaseYear ";
            }
            if ($duration !== null) {
                $sql .= "AND m.Duration = :duration ";
            }
            if ($rating !== null) {
                $sql .= "AND m.Rating = :rating ";
            }
            if ($trending !== null) {
                $sql .= "AND m.Trending = :trending ";
            }
            if ($views !== null) {
                $sql .= "AND m.Views = :views ";
            }
            if ($hero !== null) {
                $sql .= "AND m.Hero = :hero ";
            }

            $sql .= $limitClause;

            // Prepare the SQL statement
            $stmt = $this->pdo->prepare($sql);
            if ($genre !== null) {
                $stmt->bindValue(':genre', $genre);
            }
            if ($releaseYear !== null) {
                $stmt->bindValue(':releaseYear', $releaseYear);
            }
            if ($duration !== null) {
                $stmt->bindValue(':duration', $duration);
            }
            if ($rating !== null) {
                $stmt->bindValue(':rating', $rating);
            }
            if ($trending !== null) {
                $stmt->bindValue(':trending', $trending);
            }
            if ($views !== null) {
                $stmt->bindValue(':views', $views);
            }
            if ($hero !== null) {
                $stmt->bindValue(':hero', $hero);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Handle the error gracefully
            // Log the error, throw an exception, or return a default value
            return [];
        }
    }


    /**
     * Retrieves a single movie based on its ID or title.
     *
     * @param int|string $identifier The MovieID or Title of the movie to retrieve.
     * @return array|null An associative array representing the movie if found, or null if not found.
     */
    public function getMovie($identifier)
    {
        try {
            // Prepare the SQL query to retrieve the movie based on ID or Title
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
                    m.Trending,
                    m.Views,
                    m.Favorites,
                    GROUP_CONCAT(p.ImageURL) AS PreviewImages
                FROM 
                    Movies m
                LEFT JOIN 
                    PreviewImages p ON m.MovieID = p.MovieID
                WHERE 
                    m.MovieID = :identifier OR m.Title = :identifier
                GROUP BY
                    m.MovieID";

            // Prepare the SQL statement
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':identifier', $identifier);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result !== false) ? $result : null;
        } catch (PDOException $e) {
            // Handle the error gracefully
            // Log the error, throw an exception, or return a default value
            return null;
        }
    }


    /**
     * Searches for movies based on the search term in their titles or descriptions.
     *
     * @param string $searchTerm The term to search for in movie titles or descriptions.
     * @param int|null $limit The maximum number of rows to retrieve. Defaults to null (retrieve all rows).
     * @param string|null $genre Filter movies by genre. Defaults to null (no genre filter).
     * @param int|null $releaseYear Filter movies by release year. Defaults to null (no release year filter).
     * @param string|null $duration Filter movies by duration. Defaults to null (no duration filter).
     * @param string|null $rating Filter movies by rating. Defaults to null (no rating filter).
     * @param bool|null $trending Filter movies by trending status. Defaults to null (no trending filter).
     * @param int|null $views Filter movies by views. Defaults to null (no views filter).
     * @param bool|null $hero Filter movies by hero status. Defaults to null (no hero filter).
     * @return array An array of associative arrays representing the matching movies.
     */
    public function searchMovies($searchTerm, $limit = null, $genre = null, $releaseYear = null, $duration = null, $rating = null, $trending = null, $views = null, $hero = null)
    {
        try {
            $limitClause = ($limit !== null) ? "LIMIT $limit" : "";

            $sql = "SELECT 
                    *
                    FROM 
                        Movies m
                    WHERE 
                        (m.Title LIKE :searchTerm OR m.Description LIKE :searchTerm) ";

            // Add filters
            if ($genre !== null) {
                $sql .= "AND m.Genre LIKE :genre ";
                $genre = '%' . $genre . '%';
            }
            if ($releaseYear !== null) {
                $sql .= "AND m.ReleaseYear = :releaseYear ";
            }
            if ($duration !== null) {
                $sql .= "AND m.Duration = :duration ";
            }
            if ($rating !== null) {
                $sql .= "AND m.Rating = :rating ";
            }
            if ($trending !== null) {
                $sql .= "AND m.Trending = :trending ";
            }
            if ($views !== null) {
                $sql .= "AND m.Views = :views ";
            }
            if ($hero !== null) {
                $sql .= "AND m.Hero = :hero ";
            }

            $sql .= $limitClause;

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':searchTerm', "%$searchTerm%");

            if ($genre !== null) {
                $stmt->bindValue(':genre', $genre);
            }
            if ($releaseYear !== null) {
                $stmt->bindValue(':releaseYear', $releaseYear);
            }
            if ($duration !== null) {
                $stmt->bindValue(':duration', $duration);
            }
            if ($rating !== null) {
                $stmt->bindValue(':rating', $rating);
            }
            if ($trending !== null) {
                $stmt->bindValue(':trending', $trending);
            }
            if ($views !== null) {
                $stmt->bindValue(':views', $views);
            }
            if ($hero !== null) {
                $stmt->bindValue(':hero', $hero);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Handle the error gracefully
            // Log the error, throw an exception, or return a default value
            return [];
        }
    }

    public function getComingSoon($limit = null)
    {
        $limitClause = ($limit !== null) ? "LIMIT :limit" : "";

        $sql = "SELECT 
                    cs.MovieID,
                    cs.Title,
                    cs.ThumbnailUrl
                FROM 
                    coming_soon cs
                $limitClause";

        try {
            // Prepare the SQL statement
            $stmt = $this->pdo->prepare($sql);

            if ($limit !== null) {
                $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Handle the error gracefully
            // Log the error, throw an exception, or return a default value
            return [$e];
        }
    }


}


