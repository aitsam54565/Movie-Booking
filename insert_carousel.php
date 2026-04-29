<?php

include "connection.php";

if(isset($_POST['submit']))
{

$title = $_POST['title'];
$rating = $_POST['rating'];
$duration = $_POST['duration'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$folder = "Upload_Images/";  // relative to admin_carousel.php
move_uploaded_file($tmp, $folder.$image);

// DB me full path store karo
$query = "INSERT INTO carousel(title,rating,duration,description,image)
VALUES('$title','$rating','$duration','$description','$folder$image')";

$result = mysqli_query($conn,$query);

if($result){
    echo "<script>
    alert('Carousel Added Successfully');
    window.location.href='admin_carousel.php';
    </script>";
}
else{
    echo "<script>
    alert('Carousel Not Added');
    window.location.href='add_carousel.php';
    </script>";
}

}

?>