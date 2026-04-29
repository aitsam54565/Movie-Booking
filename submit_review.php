<?php
include "../admin/connection.php";
header('Content-Type: application/json');

$movie_id = isset($_POST['movie_id']) ? intval($_POST['movie_id']) : 0;
$name = mysqli_real_escape_string($conn, $_POST['name']);
$rating = intval($_POST['rating']);
$review = mysqli_real_escape_string($conn, $_POST['review']);

if($movie_id > 0 && !empty($name) && $rating >= 1 && $rating <= 5 && !empty($review)) {
    
    // Check if reviews table exists, if not create it
    $checkTable = "SHOW TABLES LIKE 'reviews'";
    $tableExists = mysqli_query($conn, $checkTable);
    
    if(mysqli_num_rows($tableExists) == 0) {
        // Create table if not exists
        $createTable = "CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            movie_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            rating INT NOT NULL,
            review TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        mysqli_query($conn, $createTable);
    }
    
    $query = "INSERT INTO reviews (movie_id, name, rating, review, created_at) 
              VALUES ($movie_id, '$name', $rating, '$review', NOW())";
    
    if(mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Review submitted successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Please fill all fields correctly']);
}
?>