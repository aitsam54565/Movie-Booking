<?php
include "connection.php";

if(!isset($_GET['id'])){
    echo "<script>alert('Slide ID missing'); window.location='admin_carousel.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn,"SELECT * FROM carousel WHERE id='$id'");
$slide = mysqli_fetch_assoc($query);

if(!$slide){
    echo "<script>alert('Slide not found'); window.location='admin_carousel.php';</script>";
    exit;
}

// Update submission
if(isset($_POST['update'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $rating = $_POST['rating'];
    $duration = mysqli_real_escape_string($conn,$_POST['duration']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $img_update = "";
    if($_FILES['image']['name'] != ""){
        $image_name = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp,"Upload_Images/".$image_name);
        $img_update = ", image='$image_name'";
    }

    $q = "UPDATE carousel SET title='$title', rating='$rating', duration='$duration', description='$description' $img_update WHERE id='$id'";
    if(mysqli_query($conn,$q)){
        echo "<script>alert('Carousel updated'); window.location='admin_carousel.php';</script>";
    } else {
        echo "<script>alert('Error updating carousel'); window.location='admin_carousel.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Carousel Slide</title>
<style>
body{background:#000;color:white;font-family:Arial;padding:40px;}
.form-box{background:#111;padding:30px;border-radius:10px;max-width:500px;margin:auto;}
.form-box input,.form-box textarea{width:100%;padding:10px;margin-bottom:15px;border:none;border-radius:6px;background:#222;color:white;}
.form-box button{width:100%;padding:12px;background:#e50914;border:none;border-radius:8px;color:white;cursor:pointer;}
.form-box button:hover{background:#c40812;}
</style>
</head>
<body>
<div class="form-box">
<h2>Update Carousel Slide</h2>
<form method="post" enctype="multipart/form-data">
<input type="text" name="title" value="<?php echo htmlspecialchars($slide['title']); ?>" required>
<input type="text" name="rating" value="<?php echo $slide['rating']; ?>" required>
<input type="text" name="duration" value="<?php echo htmlspecialchars($slide['duration']); ?>" required>
<textarea name="description" rows="4" required><?php echo htmlspecialchars($slide['description']); ?></textarea>
<label>Change Image</label>
<input type="file" name="image">
<button name="update">Update Slide</button>
</form>
</div>
</body>
</html>