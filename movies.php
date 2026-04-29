<?php
include "connection.php";
$record = mysqli_query($conn,"SELECT * FROM movies ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>JetFlix Admin - Movies</title>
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

/* ===== LOADER ===== */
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

/* Hide content initially */
#content{
display:none;
}

/* ===== SIDEBAR ===== */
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

/* ===== MAIN ===== */
.main{
margin-left:250px;
padding:40px;
flex:1;
transition: margin-left 0.3s ease;
}
.main h1{
margin-bottom:20px;
color:#e50914;
}
.main h1 i{
margin-right:10px;
}

/* ===== ADD BUTTON ===== */
.add-btn-container{
margin-bottom:20px;
text-align:right;
}
.add-btn{
background:#e50914;
color:white;
padding:10px 20px;
border-radius:8px;
text-decoration:none;
display:inline-flex;
align-items:center;
gap:8px;
transition:0.3s;
}
.add-btn:hover{
background:#b80710;
transform:translateY(-2px);
}

/* ===== TABLE ===== */
.table-container{
overflow-x: auto;
margin-top:20px;
border-radius:12px;
}
table{
width:100%;
border-collapse:collapse;
background:#111;
border-radius:12px;
overflow:auto;
min-width:800px;
}
table th,
table td{
padding:12px;
border-bottom:1px solid #333;
text-align:left;
}
table th{
background:#1a1a1a;
color:#e50914;
font-weight:600;
}
table tbody tr:hover{
background:#1a1a1a;
}
table td img{
width:100px;
height:70px;
object-fit:cover;
border-radius:6px;
}
.desc{
max-height:60px;
overflow:auto;
font-size:13px;
color:#aaa;
}
/* ===== BUTTONS ===== */
.btn{
text-decoration:none;
padding:6px 12px;
border-radius:6px;
font-weight:bold;
display:inline-flex;
align-items:center;
gap:5px;
transition:0.3s;
}
.delete{
background:#f44336;
color:white;
}
.delete:hover{
background:#da190b;
transform:scale(1.02);
}
.update{
background:#ff9800;
color:white;
}
.update:hover{
background:#e68900;
transform:scale(1.02);
}
.fa{
color:#e50914;
}
table th i{
margin-right:5px;
}
.no-data{
text-align:center;
padding:60px;
color:#888;
}
.no-data i{
font-size:48px;
margin-bottom:15px;
color:#444;
}

/* Responsive */
@media (max-width: 1024px) {
    .main h1 {
        font-size: 28px;
    }
}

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
    
    .add-btn-container {
        text-align: center;
        margin-bottom: 15px;
    }
    
    .add-btn {
        padding: 8px 16px;
        font-size: 14px;
    }
    
    .main h1 {
        font-size: 24px;
        text-align: center;
    }
    
    table {
        font-size: 12px;
        min-width: 700px;
    }
    
    table th, table td {
        padding: 10px;
    }
    
    table td img {
        width: 60px;
        height: 45px;
    }
    
    .btn {
        padding: 4px 8px;
        font-size: 11px;
    }
    
    .desc {
        font-size: 11px;
        max-height: 50px;
    }
}

@media (max-width: 480px) {
    .main {
        padding: 15px;
        padding-top: 65px;
    }
    
    .main h1 {
        font-size: 20px;
    }
    
    .add-btn {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    table {
        min-width: 650px;
    }
    
    table th, table td {
        padding: 8px;
        font-size: 11px;
    }
    
    .btn {
        padding: 3px 6px;
        font-size: 10px;
    }
    
    .btn i {
        font-size: 10px;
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

<!-- ===== LOADER ===== -->
<div id="loader-wrapper">
<div class="loader-logo"><img src="3D icon.png"></div>
<div class="loader-text">
<span>J</span><span>E</span><span>T</span>
<span>F</span><span>L</span><span>I</span><span>X</span>
</div>
</div>

<!-- ===== PAGE CONTENT ===== -->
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
<li><a href="movies.php" class="active"><i class="fa fa-film"></i> <span>Movies</span></a></li>
<li><a href="add_movies.php"><i class="fa fa-plus"></i> <span>Add Movie</span></a></li>
<li><a href="add_carousel.php"><i class="fa fa-image"></i> <span>Add Carousel</span></a></li>
<li><a href="admin_carousel.php"><i class="fa fa-tv"></i> <span>Manage Slides</span></a></li>
<li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
<li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
<li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
</ul>
<a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
</div>

<!-- MAIN -->
<div class="main">
<h1><i class="fa fa-film"></i> All Movies</h1>

<div class="add-btn-container">
<a href="add_movies.php" class="add-btn">
<i class="fa fa-plus"></i> Add New Movie
</a>
</div>

<div class="table-container">
<table>
<thead>
<tr>
<th><i class="fa fa-hashtag"></i> ID</th>
<th><i class="fa fa-heading"></i> Title</th>
<th><i class="fa fa-align-left"></i> Description</th>
<th><i class="fa fa-clock"></i> Duration</th>
<th><i class="fa fa-star"></i> Rating</th>
<th><i class="fa fa-tags"></i> Genre</th>
<th><i class="fa fa-image"></i> Image</th>
<th><i class="fa fa-trash"></i> Delete</th>
<th><i class="fa fa-edit"></i> Update</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($record) > 0): ?>
<?php while($row = mysqli_fetch_assoc($record)){ ?>
<tr>
<td>#<?php echo $row['id']; ?></td>
<td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
<td>
<div class="desc">
<?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...
</div>
</td>
<td><?php echo htmlspecialchars($row['duration']); ?></td>
<td><span style="color:#FFD54A;">⭐</span> <?php echo $row['rating']; ?>/10</td>
<td><?php echo htmlspecialchars($row['genre']); ?></td>
<td><img src="<?php echo $row['image']; ?>" alt="Poster" onerror="this.src='https://via.placeholder.com/100x70?text=No+Image'"></td>
<td>
<a href="delete_movie.php?id=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this movie?')">
<i class="fa fa-trash"></i> Delete
</a>
</td>
<td>
<a href="update_movie.php?id=<?php echo $row['id']; ?>" class="btn update">
<i class="fa fa-edit"></i> Update
</a>
</td>
</tr>
<?php } ?>
<?php else: ?>
<tr>
<td colspan="9" class="no-data">
<i class="fa fa-film"></i>
<p>No movies found. Click "Add New Movie" to add one.</p>
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load", function(){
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