<?php
include "connection.php";

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $movie_link = mysqli_real_escape_string($conn,$_POST['movie_link']);
    $duration = mysqli_real_escape_string($conn,$_POST['duration']);
    $rating = floatval($_POST['rating']);

    if(isset($_POST['genre'])){
        $genresArray = $_POST['genre'];
        $genre = mysqli_real_escape_string($conn, implode(",", $genresArray));
    }else{
        $genre = "";
    }

    // Checkboxes for display options
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    $is_top_10 = isset($_POST['is_top_10']) ? 1 : 0;

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $folder = "Upload_Images/";
    move_uploaded_file($tmp,$folder.$image);
    $imagePath = $folder.$image;

    // Insert query with all fields
    $query = "INSERT INTO movies(title, description, movie_link, duration, rating, genre, image, is_popular, is_top_10) 
              VALUES('$title','$description','$movie_link','$duration','$rating','$genre','$imagePath','$is_popular','$is_top_10')";

    $result = mysqli_query($conn,$query);

    if($result){
        echo "<script>alert('Movie Added Successfully'); window.location.href='movies.php';</script>";
    }else{
        echo "<script>alert('Failed to Add Movie: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>JetFlix - Add Movie</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{background:#000;color:white;}

/* LOADER */
#loader-wrapper{
position:fixed;top:0;left:0;width:100%;height:100%;background:#000;display:flex;
justify-content:center;align-items:center;flex-direction:column;z-index:9999;
}
.loader-logo img{height:150px;width:150px;animation:logoPulse 1.5s infinite;}
.loader-text{display:flex;gap:5px;font-size:30px;font-weight:bold;color:white;margin-top:20px;}
.loader-text span{opacity:0;color:#E50914;animation:letterFade 1.2s forwards;}
.loader-text span:nth-child(1){animation-delay:0s;}
.loader-text span:nth-child(2){animation-delay:0.2s;}
.loader-text span:nth-child(3){animation-delay:0.4s;}
.loader-text span:nth-child(4){animation-delay:0.6s;}
.loader-text span:nth-child(5){animation-delay:0.8s;}
.loader-text span:nth-child(6){animation-delay:1s;}
.loader-text span:nth-child(7){animation-delay:1.2s;}
@keyframes logoPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.2);}}
@keyframes letterFade{0%{opacity:0;transform:translateY(20px);}50%{opacity:1;transform:translateY(0);}100%{opacity:1;}}
#content{display:none;}

/* SIDEBAR */
.sidebar{
    width:250px;
    background:#111;
    height:100vh;
    padding:20px;
    display:flex;
    flex-direction:column;
    position:fixed;
    top:0;
    left:0;
    transition: transform 0.3s ease;
    z-index:1000;
}
.sidebar .logo{
    color:red;
    margin-bottom:20px;
    font-size:24px;
}
.profile{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:30px;
}
.profile img{
    width:40px;
    border-radius:50%;
    border:2px solid #E50914;
}
ul{
    list-style:none;
    flex:1;
}
ul li{
    margin-bottom:10px;
}
ul li a{
    display:block;
    padding:12px;
    color:#ddd;
    text-decoration:none;
    transition:0.3s;
    white-space: nowrap;
}
ul li a i{
    color:#e50914;
    margin-right:10px;
    width:20px;
}
ul li a:hover,
ul li a.active{
    background:#222;
    border-radius:6px;
    color:#e50914;
}
ul li a:hover i,
ul li a.active i{
    color:#e50914;
}
.logout {
    background:red;
    border:none;
    padding:12px;
    color:white;
    border-radius:8px;
    cursor:pointer;
    width: 100%;
    transition:0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.logout:hover {
    background: #e50914;
}
.logout i{
    color:white;
}

/* Mobile Sidebar Toggle Button */
.sidebar-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1001;
    background: #e50914;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    transition: 0.3s;
}
.sidebar-toggle:hover {
    background: #b80710;
    transform: scale(1.05);
}

/* MAIN */
.main{
    margin-left:250px;
    padding:40px;
    flex:1;
    transition: margin-left 0.3s ease;
}

/* FORM */
.add-movie-form{
    background:#111;
    padding:30px;
    border-radius:15px;
    max-width:650px;
    border:1px solid #222;
}
.add-movie-form input,
.add-movie-form textarea,
.add-movie-form select{
    width:100%;
    margin-bottom:18px;
    padding:12px 15px;
    border:none;
    border-radius:8px;
    background:#222;
    color:white;
    font-size:14px;
}
.add-movie-form input:focus,
.add-movie-form textarea:focus,
.add-movie-form select:focus{
    outline:none;
    border:1px solid #e50914;
}
.add-movie-form button{
    width:100%;
    padding:14px;
    background:#e50914;
    border:none;
    border-radius:8px;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.add-movie-form button:hover{
    background:#b80710;
    transform:translateY(-2px);
}
.fa{
    color:#e50914;
}
label{
    display:block;
    margin-bottom:8px;
    color:#ddd;
    font-size:14px;
    font-weight:500;
}
label i{
    margin-right:8px;
}

/* Checkbox Styles */
.display-options{
    background:#1a1a1a;
    padding:18px;
    border-radius:10px;
    margin:15px 0;
    border:1px solid #222;
}
.display-options h4{
    color:#e50914;
    margin-bottom:12px;
    font-size:15px;
}
.display-options h4 i{
    margin-right:8px;
}
.display-options label{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:12px;
    cursor:pointer;
    color:#ddd;
    font-size:14px;
}
.display-options input[type="checkbox"]{
    width:auto;
    margin:0;
    transform:scale(1.1);
    cursor:pointer;
}
.display-options small{
    display:block;
    margin-top:12px;
    color:#888;
    font-size:12px;
}
.display-options small i{
    margin-right:5px;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .sidebar {
        transform: translateX(-100%);
        z-index: 1000;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .main {
        margin-left: 0;
        padding: 20px;
        padding-top: 70px;
    }
    
    .add-movie-form {
        padding: 20px;
        max-width: 100%;
    }
    
    .add-movie-form input,
    .add-movie-form textarea,
    .add-movie-form select {
        padding: 10px 12px;
        font-size: 13px;
    }
    
    .add-movie-form button {
        padding: 12px;
        font-size: 14px;
    }
    
    .display-options {
        padding: 15px;
    }
    
    .display-options h4 {
        font-size: 14px;
    }
    
    .display-options label {
        font-size: 13px;
    }
    
    h2 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .main {
        padding: 15px;
        padding-top: 65px;
    }
    
    .add-movie-form {
        padding: 15px;
    }
    
    .add-movie-form input,
    .add-movie-form textarea,
    .add-movie-form select {
        padding: 8px 10px;
        font-size: 12px;
        margin-bottom: 12px;
    }
    
    .add-movie-form button {
        padding: 10px;
        font-size: 13px;
    }
    
    h2 {
        font-size: 20px;
        margin-bottom: 20px;
    }
    
    .display-options {
        padding: 12px;
    }
    
    .display-options h4 {
        font-size: 13px;
    }
    
    .display-options label {
        font-size: 12px;
    }
    
    .sidebar {
        width: 80%;
        max-width: 280px;
    }
}
</style>
</head>
<body>

<!-- Mobile Sidebar Toggle Button -->
<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fa fa-bars"></i>
</button>

<div id="loader-wrapper">
<div class="loader-logo"><img src="3D icon.png"></div>
<div class="loader-text"><span>J</span><span>E</span><span>T</span><span>F</span><span>L</span><span>I</span><span>X</span></div>
</div>

<div id="content">
<div class="sidebar" id="sidebar">
<h2 class="logo">JetFlix</h2>
<div class="profile"><img src="admin.png"><span>Admin</span></div>
<ul>
    <li><a href="dashboard.php"><i class="fa fa-home"></i> <span>Home</span></a></li>
    <li><a href="movies.php"><i class="fa fa-film"></i> <span>Movies</span></a></li>
    <li><a href="add_movies.php" class="active"><i class="fa fa-plus"></i> <span>Add Movie</span></a></li>
    <li><a href="add_carousel.php"><i class="fa fa-image"></i> <span>Add Carousel</span></a></li>
    <li><a href="admin_carousel.php"><i class="fa fa-tv"></i> <span>Manage Slides</span></a></li>
    <li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
    <li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
    <li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
</ul>
<a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
</div>

<div class="main">
<h2 style="color:#e50914;margin-bottom:25px;"><i class="fa fa-plus"></i> Add New Movie</h2>

<form class="add-movie-form" method="post" enctype="multipart/form-data">
<input type="text" name="title" placeholder="Movie Title" required>
<textarea name="description" placeholder="Movie Description" rows="4" required></textarea>
<input type="url" name="movie_link" placeholder="Enter Movie Link (YouTube, Google Drive, etc.)" required>
<input type="text" name="duration" placeholder="Time Duration (e.g. 2h 15m)" required>
<input type="number" step="0.1" min="0" max="10" name="rating" placeholder="Rating (0 - 10)" required>

<label><i class="fa fa-tags"></i> Select Genre(s)</label>
<select name="genre[]" multiple required>
<option value="Action">Action</option><option value="Adventure">Adventure</option>
<option value="Comedy">Comedy</option><option value="Cartoon">Cartoon</option>
<option value="Drama">Drama</option><option value="Horror">Horror</option>
<option value="Kids">Kids</option><option value="Romance">Romance</option>
<option value="Sci-Fi">Sci-Fi</option><option value="Thriller">Thriller</option>
</select>

<label><i class="fa fa-image"></i> Upload Movie Poster</label>
<input type="file" name="image" required>

<!-- Display Options -->
<div class="display-options">
<h4><i class="fa-solid fa-tag"></i> Where to show this movie?</h4>
<label>
    <input type="checkbox" name="is_popular" value="1">
    <i class="fa-solid fa-fire" style="color:#e50914"></i> Show in POPULAR MOVIES Slider (Home Page)
</label>
<label>
    <input type="checkbox" name="is_top_10" value="1">
    <i class="fa-solid fa-trophy" style="color:#ffd700"></i> Show in TOP 10 Section (Home Page)
</label>
<small><i class="fa-regular fa-circle-info"></i> Tip: Aap ek movie ko dono sections mein bhi dikha sakte hain</small>
</div>

<button name="submit"><i class="fas fa-plus"></i> Add Movie</button>
</form>
</div>
</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load",function(){
const loader = document.getElementById("loader-wrapper");
const content = document.getElementById("content");
setTimeout(()=>{
loader.style.transition="opacity 1s";
loader.style.opacity="0";
setTimeout(()=>{loader.style.display="none"; content.style.display="block";},1000);
},2500);
});

// ========== MOBILE SIDEBAR TOGGLE ==========
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');

if(sidebarToggle) {
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const isMobile = window.innerWidth <= 768;
    if(isMobile && sidebar && sidebar.classList.contains('active')) {
        if(!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// Handle window resize - reset sidebar state
window.addEventListener('resize', function() {
    if(window.innerWidth > 768 && sidebar) {
        sidebar.classList.remove('active');
    }
});
</script>
</body>
</html>