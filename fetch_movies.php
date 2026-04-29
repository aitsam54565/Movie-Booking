<?php
include "connection.php";
header('Content-Type: application/json');

$query = "SELECT id, title, description, duration, rating, genre, image, movie_link FROM movies ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$movies = [];
while($row = mysqli_fetch_assoc($result)){
    // Fix: Remove 'Upload_Images/' from image path if exists
    $image = $row['image'];
    if(strpos($image, 'Upload_Images/') === 0){
        $image = substr($image, 13); // Remove 'Upload_Images/'
    }
    
    $movies[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'description' => $row['description'],
        'duration' => $row['duration'],
        'rating' => $row['rating'],
        'genre' => $row['genre'],
        'image' => $image,  // Now only filename
        'movie_link' => $row['movie_link']
    ];
}
echo json_encode($movies);
?>

