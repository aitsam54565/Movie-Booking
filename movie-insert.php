<?php
include "connection.php";

if(isset($_POST['submit'])){

$title = mysqli_real_escape_string($conn,$_POST['title']);
$description = mysqli_real_escape_string($conn,$_POST['description']);
$Link = mysqli_real_escape_string($conn,$_POST['movie_link']);
$duration = mysqli_real_escape_string($conn,$_POST['duration']);
$rating = floatval($_POST['rating']);

if(isset($_POST['genre'])){
$genresArray = $_POST['genre'];
$genre = mysqli_real_escape_string($conn, implode(",", $genresArray));
}else{
$genre = "";
}

$is_top = isset($_POST['is_top']) ? 1 : 0;

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$folder = "Upload_Images/";
move_uploaded_file($tmp,$folder.$image);

$imagePath = $folder.$image;

$query = "INSERT INTO movies(title,description,duration,rating,genre,image,is_top)
VALUES('$title','$description','$duration','$rating','$genre','$imagePath','$is_top')";

$result = mysqli_query($conn,$query);

if($result){
echo "<script>alert('Movie Added Successfully'); window.location.href='movies.php';</script>";
}else{
echo "<script>alert('Failed to Add Movie');</script>";
}

}
?>