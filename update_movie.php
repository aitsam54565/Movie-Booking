<?php
include 'connection.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = mysqli_query($conn,"SELECT * FROM movies WHERE id='$id'");
    $movie = mysqli_fetch_assoc($query);
}

// Update form submission
if(isset($_POST['update'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $duration = mysqli_real_escape_string($conn,$_POST['duration']);
    $rating = floatval($_POST['rating']);
    $genre = mysqli_real_escape_string($conn,$_POST['genre']);

    // Image handling
    if($_FILES['image']['name'] != ""){
        $image_loc = $_FILES['image']['tmp_name'];
        $image_name = $_FILES['image']['name'];
        $image_des = "Upload_Images/".$image_name;
        move_uploaded_file($image_loc,$image_des);
        $query_img = ", image='$image_des'";
    }else{
        $query_img = "";
    }

    $query_update = "UPDATE movies SET title='$title', description='$description', duration='$duration', rating='$rating', genre='$genre' $query_img WHERE id='$id'";
    
    if(mysqli_query($conn,$query_update)){
        echo "<script>alert('Movie Updated Successfully'); window.location='movies.php';</script>";
    }else{
        echo "<script>alert('Error Updating Movie'); window.location='movies.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Movie</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{background:#000;color:white;font-family:Arial;padding:40px;}
.form-box{background:#111;padding:30px;border-radius:10px;max-width:500px;margin:auto;}
.form-box input,.form-box textarea,.form-box select{width:100%;padding:10px;margin-bottom:15px;border:none;border-radius:6px;background:#222;color:white;}
.form-box button{width:100%;padding:12px;background:#e50914;border:none;border-radius:8px;color:white;cursor:pointer;}
.form-box button:hover{background:#c40812;}
</style>
</head>
<body>

<div class="form-box">
<h2>Update Movie</h2>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="title" value="<?php echo $movie['title']; ?>" required>
<textarea name="description" rows="4" required><?php echo $movie['description']; ?></textarea>
<input type="text" name="duration" value="<?php echo $movie['duration']; ?>" required>
<input type="number" step="0.1" min="0" max="10" name="rating" value="<?php echo $movie['rating']; ?>" required>
<input type="text" name="genre" value="<?php echo $movie['genre']; ?>" required>
<label>Change Image</label>
<input type="file" name="image">
<button name="update">Update Movie</button>
</form>
</div>

</body>
</html>