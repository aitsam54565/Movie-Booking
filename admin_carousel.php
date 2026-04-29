<?php
include "connection.php";

// Fetch carousel slides
$query = "SELECT * FROM carousel ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Manage Carousel - JetFlix Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== GENERAL ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}
body{
    background:#000;
    color:white;
}

/* ===== LOADER ===== */
#loader-wrapper{
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:#000;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    z-index:9999;
}
.loader-logo img{
    animation: logoPulse 1.5s infinite;
    height:150px; width:150px;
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
    animation: letterFade 1.2s forwards;
    color:#E50914;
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
    0%{opacity:0; transform:translateY(20px);}
    50%{opacity:1; transform:translateY(0);}
    100%{opacity:1; transform:translateY(0);}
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

/* ===== MAIN ===== */
#content{
    display:none;
    margin-left:250px;
    padding:40px;
    transition: margin-left 0.3s ease;
}
.main h1{
    margin-bottom:20px;
    color: #e50914;
}
.main h1 i{
    color:#e50914;
    margin-right:10px;
}

/* ===== ADD BUTTON ===== */
.add-btn-container {
    margin-bottom: 30px;
    text-align: right;
}
.add-btn {
    background: linear-gradient(135deg, #e50914, #b80710);
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(229,9,20,0.4);
}

/* ===== CARDS ===== */
.card-container{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 20px;
}
.card{
    background: #111;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #222;
}
.card:hover{
    transform: translateY(-5px);
    border-color: #e50914;
    box-shadow: 0 10px 25px rgba(229,9,20,0.2);
}
.card-img{
    width: 100%;
    height: 220px;
    overflow: hidden;
}
.card-img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.card:hover .card-img img{
    transform: scale(1.05);
}
.card-body{
    padding: 20px;
}
.card-title{
    font-size: 20px;
    font-weight: 600;
    color: #e50914;
    margin-bottom: 10px;
}
.card-rating{
    color: #FFD54A;
    margin-bottom: 8px;
    font-size: 14px;
}
.card-duration{
    color: #888;
    margin-bottom: 12px;
    font-size: 14px;
}
.card-duration i{
    color: #e50914;
    margin-right: 5px;
}
.card-description{
    color: #aaa;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 15px;
}
.card-buttons{
    display: flex;
    gap: 12px;
    margin-top: 10px;
}
.btn{
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-delete{
    background: #f44336;
    color: white;
}
.btn-delete:hover{
    background: #da190b;
    transform: scale(1.02);
}
.btn-update{
    background: #ff9800;
    color: white;
}
.btn-update:hover{
    background: #e68900;
    transform: scale(1.02);
}
.no-data{
    text-align: center;
    padding: 60px;
    color: #888;
    grid-column: 1 / -1;
}
.no-data i{
    font-size: 64px;
    margin-bottom: 15px;
    color: #444;
}
.no-data p{
    font-size: 16px;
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
    
    #content {
        margin-left: 0;
        padding: 20px;
        padding-top: 70px;
    }
    
    .card-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .add-btn-container {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .add-btn {
        padding: 8px 18px;
        font-size: 14px;
    }
    
    .main h1 {
        font-size: 24px;
        text-align: center;
    }
    
    .card-body {
        padding: 15px;
    }
    
    .card-title {
        font-size: 18px;
    }
    
    .card-description {
        font-size: 13px;
    }
    
    .btn {
        padding: 6px 12px;
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    #content {
        padding: 15px;
        padding-top: 65px;
    }
    
    .card-img {
        height: 180px;
    }
    
    .card-body {
        padding: 12px;
    }
    
    .card-title {
        font-size: 16px;
    }
    
    .card-description {
        font-size: 12px;
    }
    
    .btn {
        padding: 5px 10px;
        font-size: 11px;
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

<!-- Loader -->
<div id="loader-wrapper">
    <div class="loader-logo"><img src="./3D icon.png" alt="Logo"></div>
    <div class="loader-text">
        <span>J</span><span>E</span><span>T</span>
        <span>F</span><span>L</span><span>I</span><span>X</span>
    </div>
</div>

<!-- Page Content -->
<div id="content">

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <h2 class="logo">JetFlix</h2>
        <div class="profile">
            <img src="admin.png" alt="Admin">
            <span>Admin</span>
        </div>
        <ul>
            <li><a href="dashboard.php"><i class="fa fa-home"></i> <span>Home</span></a></li>
            <li><a href="movies.php"><i class="fa fa-film"></i> <span>Movies</span></a></li>
            <li><a href="add_movies.php"><i class="fa fa-plus"></i> <span>Add Movie</span></a></li>
            <li><a href="add_carousel.php"><i class="fa fa-image"></i> <span>Add Carousel</span></a></li>
            <li><a href="admin_carousel.php" class="active"><i class="fa fa-tv"></i> <span>Manage Slides</span></a></li>
            <li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
            <li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
            <li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
        </ul>
        <a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h1><i class="fa fa-tv"></i> Manage Carousel Slides</h1>
        
        <div class="add-btn-container">
            <a href="add_carousel.php" class="add-btn">
                <i class="fa fa-plus"></i> Add New Slide
            </a>
        </div>
        
        <div class="card-container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    $imgPath = $row['image'];
                    if(strpos($imgPath, 'Upload_Images/') !== false){
                        $imgPath = str_replace('Upload_Images/', '', $imgPath);
                    }
                ?>
                <div class="card">
                    <div class="card-img">
                        <img src="Upload_Images/<?php echo htmlspecialchars($imgPath); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" onerror="this.src='https://via.placeholder.com/350x220?text=No+Image'">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="card-rating">
                            <?php 
                            $rating = floatval($row['rating']);
                            $fullStars = floor($rating);
                            $halfStar = (($rating - $fullStars) >= 0.5) ? 1 : 0;
                            $emptyStars = 5 - $fullStars - $halfStar;
                            for($i = 0; $i < $fullStars; $i++) echo '<i class="fa-solid fa-star"></i>';
                            if($halfStar) echo '<i class="fa-solid fa-star-half-stroke"></i>';
                            for($i = 0; $i < $emptyStars; $i++) echo '<i class="fa-regular fa-star"></i>';
                            ?>
                            <span style="color: #888; margin-left: 8px;"><?php echo $rating; ?>/5</span>
                        </div>
                        <div class="card-duration">
                            <i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($row['duration']); ?>
                        </div>
                        <div class="card-description">
                            <?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?>...
                        </div>
                        <div class="card-buttons">
                            <a href="update_carousel.php?id=<?php echo $row['id']; ?>" class="btn btn-update">
                                <i class="fa fa-edit"></i> Update
                            </a>
                            <a href="delete_carousel.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this slide?')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fa fa-image"></i>
                    <p>No carousel slides found. Click "Add New Slide" to create one.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load", function(){
    const loader = document.getElementById("loader-wrapper");
    const content = document.getElementById("content");
    setTimeout(()=>{
        loader.style.transition = "opacity 1s";
        loader.style.opacity = 0;
        setTimeout(()=>{
            loader.style.display = "none";
            content.style.display = "block";
        }, 1000);
    }, 2500);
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