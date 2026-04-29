<?php
include "connection.php";

// Handle user deletion
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $user_id = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM users WHERE id = $user_id";
    mysqli_query($conn, $deleteQuery);
    header('Location: users.php');
    exit;
}

// Get all users
$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$total_users = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users - JetFlix Admin</title>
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
}
.logout:hover {
    background: #e50914;
}
.logout i{
    color:white;
    margin-right:10px;
}

/* ===== MAIN ===== */
#content{
    display:none;
    margin-left:250px;
    padding:40px;
}
.main h1{
    margin-bottom:20px;
    color: #e50914;
}
.main h1 i{
    color:#e50914;
    margin-right:10px;
}

/* ===== STATS ===== */
.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}
.stat-card {
    background: #111;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid #222;
    flex: 1;
    min-width: 180px;
    transition: 0.3s;
}
.stat-card:hover {
    transform: translateY(-5px);
    border-color: #e50914;
}
.stat-card i {
    font-size: 32px;
    color: #e50914;
    margin-bottom: 10px;
}
.stat-card h3 {
    font-size: 28px;
    margin-bottom: 5px;
    color: white;
}
.stat-card p {
    color: #888;
    font-size: 14px;
}

/* ===== TABLE ===== */
.users-table {
    background: #111;
    border-radius: 12px;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #222;
}
th {
    background: #1a1a1a;
    color: #e50914;
    font-weight: 600;
}
tr:hover {
    background: #1a1a1a;
}
.delete-btn {
    background: #f44336;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.delete-btn:hover {
    background: #da190b;
    transform: scale(1.05);
}
.no-data {
    text-align: center;
    padding: 40px;
    color: #888;
}
.no-data i {
    font-size: 48px;
    margin-bottom: 15px;
    color: #444;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        width: 70px;
    }
    .sidebar .logo span,
    .sidebar .profile span,
    .sidebar ul li a span {
        display: none;
    }
    .sidebar ul li a i{
        margin-right:0;
    }
    #content {
        margin-left: 70px;
        padding: 20px;
    }
    .stats {
        flex-direction: column;
    }
    .stat-card {
        min-width: auto;
    }
    .users-table {
        font-size: 12px;
    }
    th, td {
        padding: 10px;
    }
}
</style>
</head>
<body>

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
    <div class="sidebar">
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
            <li><a href="admin_carousel.php"><i class="fa fa-tv"></i> <span>Manage Slides</span></a></li>
            <li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
            <li><a href="users.php" class="active"><i class="fa fa-user"></i> <span>Users</span></a></li>
            <li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
        </ul>
        <a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h1><i class="fa fa-users"></i> User Management</h1>
        
        <div class="stats">
            <div class="stat-card">
                <i class="fa fa-users"></i>
                <h3><?php echo $total_users; ?></h3>
                <p>Total Registered Users</p>
            </div>
            <div class="stat-card">
                <i class="fa fa-user-plus"></i>
                <h3><?php 
                    $today = date('Y-m-d');
                    $todayQuery = "SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = '$today'";
                    $todayResult = mysqli_query($conn, $todayQuery);
                    $todayCount = mysqli_fetch_assoc($todayResult)['count'];
                    echo $todayCount;
                ?></h3>
                <p>Joined Today</p>
            </div>
            <div class="stat-card">
                <i class="fa fa-calendar"></i>
                <h3><?php 
                    $monthQuery = "SELECT COUNT(*) as count FROM users WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
                    $monthResult = mysqli_query($conn, $monthQuery);
                    $monthCount = mysqli_fetch_assoc($monthResult)['count'];
                    echo $monthCount;
                ?></h3>
                <p>Joined This Month</p>
            </div>
        </div>

        <div class="users-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="users.php?delete=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone!')">
                                    <button class="delete-btn"><i class="fa fa-trash"></i> Delete</button>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">
                                <i class="fa fa-users"></i>
                                <p>No users registered yet</p>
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
        loader.style.transition = "opacity 1s";
        loader.style.opacity = 0;
        setTimeout(()=>{
            loader.style.display = "none";
            content.style.display = "block";
        }, 1000);
    }, 2500);
});
</script>

</body>
</html>