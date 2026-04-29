<?php
include 'connection.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Optional: Remove image from server
    $query_img = mysqli_query($conn,"SELECT image FROM movies WHERE id='$id'");
    $row_img = mysqli_fetch_assoc($query_img);
    if(file_exists($row_img['image'])){
        unlink($row_img['image']);
    }

    // Delete movie
    $query = "DELETE FROM movies WHERE id='$id'";
    if(mysqli_query($conn,$query)){
        echo "<script>alert('Movie Deleted Successfully'); window.location='movies.php';</script>";
    }else{
        echo "<script>alert('Error deleting movie'); window.location='movies.php';</script>";
    }
}
?>