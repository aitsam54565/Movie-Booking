<?php
include "connection.php";

if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $folder = "Upload_Images/";
    move_uploaded_file($tmp, $folder . $image);
    $imagePath = $folder . $image;
    
    $query = "INSERT INTO carousel (title, rating, duration, description, image) 
              VALUES ('$title', '$rating', '$duration', '$description', '$imagePath')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo "<script>alert('Carousel Slide Added Successfully'); window.location.href='admin_carousel.php';</script>";
    } else {
        echo "<script>alert('Failed to Add Slide: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Jetflix Admin - Add Carousel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#000;
color:white;
}

/* LOADER */
#loader-wrapper{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:#000;
display:flex;
justify-content:center;
align-items:center;
flex-direction:column;
z-index:9999;
}
.loader-logo img{
height:150px;
width:150px;
animation:logoPulse 1.5s infinite;
}
.loader-text{
display:flex;
gap:5px;
font-size:30px;
font-weight:bold;
color:white;
margin-top:20px;
}
.loader-text span{
opacity:0;
color:#E50914;
animation:letterFade 1.2s forwards;
}
.loader-text span:nth-child(1){animation-delay:0s;}
.loader-text span:nth-child(2){animation-delay:0.2s;}
.loader-text span:nth-child(3){animation-delay:0.4s;}
.loader-text span:nth-child(4){animation-delay:0.6s;}
.loader-text span:nth-child(5){animation-delay:0.8s;}
.loader-text span:nth-child(6){animation-delay:1s;}
.loader-text span:nth-child(7){animation-delay:1.2s;}
@keyframes logoPulse{
0%,100%{transform:scale(1);}
50%{transform:scale(1.2);}
}
@keyframes letterFade{
0%{opacity:0;transform:translateY(20px);}
50%{opacity:1;transform:translateY(0);}
100%{opacity:1;}
}

#content{
display:none;
}

/* SIDEBAR */
.sidebar{
width:250px;
background:#111;
height:100vh;
padding:20px;
display:flex;
flex-direction:column;
position:fixed;
left:0;
top:0;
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
width:100%;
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
.fa{
color:#e50914;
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
.form-box{
background:#111;
padding:30px;
border-radius:15px;
max-width:600px;
border:1px solid #222;
}
.form-box h2{
margin-bottom:20px;
color:#e50914;
}
.form-box h2 i{
margin-right:10px;
}
.form-group{
margin-bottom:18px;
}
.form-group label{
display:block;
margin-bottom:8px;
color:#ddd;
font-size:14px;
font-weight:500;
}
.form-group label i{
margin-right:8px;
}
.form-group input,
.form-group textarea{
width:100%;
padding:12px 15px;
border:none;
border-radius:8px;
background:#222;
color:white;
font-size:14px;
transition:0.3s;
}
.form-group input:focus,
.form-group textarea:focus{
outline:none;
border:1px solid #e50914;
}
.form-group textarea{
resize:vertical;
min-height:100px;
}
.row{
display:flex;
gap:15px;
}
.row .form-group{
flex:1;
}
.submit-btn{
margin-top:10px;
background:#e50914;
border:none;
padding:14px;
width:100%;
border-radius:8px;
color:white;
cursor:pointer;
font-size:16px;
font-weight:600;
transition:0.3s;
}
.submit-btn:hover{
background:#b80710;
transform:translateY(-2px);
}
.submit-btn i{
margin-right:8px;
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
    
    .form-box {
        padding: 20px;
        max-width: 100%;
    }
    
    .row {
        flex-direction: column;
        gap: 0;
    }
    
    .form-group input,
    .form-group textarea {
        padding: 10px 12px;
        font-size: 13px;
    }
    
    .submit-btn {
        padding: 12px;
        font-size: 14px;
    }
    
    h2 {
        font-size: 22px;
    }
}

@media (max-width: 480px) {
    .main {
        padding: 15px;
        padding-top: 65px;
    }
    
    .form-box {
        padding: 15px;
    }
    
    .form-group input,
    .form-group textarea {
        padding: 8px 10px;
        font-size: 12px;
    }
    
    .form-group {
        margin-bottom: 12px;
    }
    
    .submit-btn {
        padding: 10px;
        font-size: 13px;
    }
    
    h2 {
        font-size: 20px;
        margin-bottom: 15px;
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

<!-- LOADER -->
<div id="loader-wrapper">
<div class="loader-logo"><img src="3D icon.png"></div>
<div class="loader-text">
<span>J</span><span>E</span><span>T</span>
<span>F</span><span>L</span><span>I</span><span>X</span>
</div>
</div>

<div id="content">

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
<h2 class="logo">JetFlix</h2>
<div class="profile">
<img src="admin.png">
<span>Admin</span>
</div>
<ul>
<li><a href="dashboard.php"><i class="fa fa-home"></i> <span>Home</span></a></li>
<li><a href="movies.php"><i class="fa fa-film"></i> <span>Movies</span></a></li>
<li><a href="add_movies.php"><i class="fa fa-plus"></i> <span>Add Movie</span></a></li>
<li><a href="add_carousel.php" class="active"><i class="fa fa-image"></i> <span>Add Carousel</span></a></li>
<li><a href="admin_carousel.php"><i class="fa fa-tv"></i> <span>Manage Slides</span></a></li>
<li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
<li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
<li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
</ul>
<a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
</div>

<!-- MAIN -->
<div class="main">
<div class="form-box">
<h2><i class="fa fa-image"></i> Add Carousel Slide</h2>

<form action="" method="POST" enctype="multipart/form-data">
<div class="form-group">
<label><i class="fa fa-heading"></i> Carousel Title</label>
<input type="text" name="title" placeholder="Enter slide title" required>
</div>

<div class="row">
<div class="form-group">
<label><i class="fa fa-star"></i> Rating</label>
<input type="text" name="rating" placeholder="e.g., 4.5" required>
</div>
<div class="form-group">
<label><i class="fa fa-clock"></i> Duration</label>
<input type="text" name="duration" placeholder="e.g., 2h 30min" required>
</div>
</div>

<div class="form-group">
<label><i class="fa fa-align-left"></i> Description</label>
<textarea name="description" placeholder="Enter slide description" required></textarea>
</div>

<div class="form-group">
<label><i class="fa fa-image"></i> Upload Image</label>
<input type="file" name="image" accept="image/*" required>
</div>

<button class="submit-btn" name="submit">
<i class="fa fa-plus"></i> Add Carousel Slide
</button>
</form>
</div>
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
setTimeout(()=>{
loader.style.display="none";
content.style.display="block";
},1000);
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