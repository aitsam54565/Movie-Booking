<?php
include "connection.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Optional: remove image file from server
    $query_img = mysqli_query($conn,"SELECT image FROM carousel WHERE id='$id'");
    $row_img = mysqli_fetch_assoc($query_img);
    if(file_exists("Upload_Images/".$row_img['image'])){
        unlink("Upload_Images/".$row_img['image']);
    }

    // Delete record
    $query = "DELETE FROM carousel WHERE id='$id'";
    if(mysqli_query($conn,$query)){
        echo "<script>alert('Carousel slide deleted'); window.location='admin_carousel.php';</script>";
    } else {
        echo "<script>alert('Error deleting slide'); window.location='admin_carousel.php';</script>";
    }
}
?>