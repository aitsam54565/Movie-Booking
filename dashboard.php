<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>JetFlix Admin Dashboard</title>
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

/* ===== SIDEBAR - FULLY RESPONSIVE ===== */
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
    transition: all 0.3s ease;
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
    width:20px;
    margin-right:10px;
}
ul li a:hover,
ul li a.active{
    background:#222;
    border-radius:6px;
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
    margin-right:10px;
}

/* ===== CARDS - EQUAL SIZE FIX ===== */
.cards{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 20px;
}
.card{
    background: #111;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #222;
    transition: 0.5s;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 180px;
}
.card:hover{
    transform: translateY(-5px);
    border-color: #e50914;
}
.card h3{
    color: #e50914;
    margin-bottom: 15px;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.card h3 i{
    font-size: 24px;
}
.card p{
    color: #aaa;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
    flex: 1;
}
.fa{
    color: #E50914;
}
a{
    text-decoration: none;
}

/* Responsive Sidebar & Cards */
@media (max-width: 1024px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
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
    
    #content {
        margin-left: 0;
        padding: 20px;
        padding-top: 70px;
    }
    
    .cards {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .card {
        padding: 20px;
        min-height: 150px;
    }
    
    .card h3 {
        font-size: 18px;
    }
    
    .card p {
        font-size: 13px;
    }
    
    .main h1 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    #content {
        padding: 15px;
        padding-top: 65px;
    }
    
    .card {
        padding: 15px;
    }
    
    .card h3 {
        font-size: 16px;
        margin-bottom: 10px;
    }
    
    .card p {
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
            <li><a href="dashboard.php" class="active"><i class="fa fa-home"></i> <span>Home</span></a></li>
            <li><a href="movies.php"><i class="fa fa-film"></i> <span>Movies</span></a></li>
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
        <h1><i class="fa fa-tachometer"></i> Welcome, Admin</h1>
        <div class="cards">
            <!-- Manage Movies Card -->
            <a href="movies.php">
                <div class="card">
                    <h3><i class="fa fa-clapperboard"></i> Manage Movies</h3>
                    <p>Add, edit, or delete movies with poster, trailer, and ratings.</p>
                </div>
            </a>
            
            <!-- Manage Carousel Card -->
            <a href="add_carousel.php">
                <div class="card">
                    <h3><i class="fa fa-landmark"></i> Manage Carousel</h3>
                    <p>Edit Carousel names and their images.</p>
                </div>
            </a>
            
            <!-- Message Card -->
            <a href="messages.php">
                <div class="card">
                    <h3><i class="fa fa-envelope"></i> Message</h3>
                    <p>View and manage user messages and inquiries.</p>
                </div>
            </a>
            
            <!-- View Users Card -->
            <a href="users.php">
                <div class="card">
                    <h3><i class="fa fa-user"></i> View Users</h3>
                    <p>List of all registered users in the system.</p>
                </div>
            </a>
            
            <!-- Booking Records Card -->
            <a href="booking.php">
                <div class="card">
                    <h3><i class="fa fa-file"></i> Booking Records</h3>
                    <p>Track and manage all user bookings.</p>
                </div>
            </a>
            
            <!-- Add New Movie Card -->
            <a href="add_movies.php">
                <div class="card">
                    <h3><i class="fa fa-plus"></i> Add New Movie</h3>
                    <p>Submit details to upload a new movie into the system.</p>
                </div>
            </a>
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
    if(isMobile && sidebar.classList.contains('active')) {
        if(!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// Handle window resize - reset sidebar state
window.addEventListener('resize', function() {
    if(window.innerWidth > 768) {
        sidebar.classList.remove('active');
    }
});
</script>

</body>
</html>