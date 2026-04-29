<?php
include "connection.php";

// Handle booking status update
if(isset($_GET['update_status']) && is_numeric($_GET['update_status'])){
    $booking_id = intval($_GET['update_status']);
    $status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : 'pending';
    $updateQuery = "UPDATE bookings SET status = '$status' WHERE id = $booking_id";
    mysqli_query($conn, $updateQuery);
    header('Location: booking.php');
    exit;
}

// Handle order status update
if(isset($_GET['update_order']) && is_numeric($_GET['update_order'])){
    $order_id = intval($_GET['update_order']);
    $status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : 'pending';
    $updateQuery = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    mysqli_query($conn, $updateQuery);
    header('Location: booking.php');
    exit;
}

// Get all bookings (from movie_details booking)
$bookingsQuery = "SELECT b.*, m.title as movie_title 
                  FROM bookings b 
                  LEFT JOIN movies m ON b.movie_id = m.id 
                  ORDER BY b.created_at DESC";
$bookingsResult = mysqli_query($conn, $bookingsQuery);
$total_bookings = mysqli_num_rows($bookingsResult);

// Get all orders (from checkout)
$ordersQuery = "SELECT * FROM orders ORDER BY created_at DESC";
$ordersResult = mysqli_query($conn, $ordersQuery);
$total_orders = mysqli_num_rows($ordersResult);

// Get statistics
$pendingBookingsQuery = "SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'";
$pendingBookingsResult = mysqli_query($conn, $pendingBookingsQuery);
$pendingBookings = mysqli_fetch_assoc($pendingBookingsResult)['count'];

$pendingOrdersQuery = "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'";
$pendingOrdersResult = mysqli_query($conn, $pendingOrdersQuery);
$pendingOrders = mysqli_fetch_assoc($pendingOrdersResult)['count'];

$total_pending = $pendingBookings + $pendingOrders;
$total_all = $total_bookings + $total_orders;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings Management - JetFlix Admin</title>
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

/* ===== TABS ===== */
.tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    border-bottom: 2px solid #333;
}
.tab-btn {
    background: transparent;
    border: none;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    color: #888;
    cursor: pointer;
    transition: 0.3s;
}
.tab-btn.active {
    color: #e50914;
    border-bottom: 2px solid #e50914;
    margin-bottom: -2px;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}

/* ===== BOOKINGS TABLE ===== */
.bookings-table {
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
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}
.status-pending {
    background: #ff9800;
    color: #000;
}
.status-accepted {
    background: #4caf50;
    color: white;
}
.status-completed {
    background: #4caf50;
    color: white;
}
.status-cancelled {
    background: #f44336;
    color: white;
}
.status-processing {
    background: #2196f3;
    color: white;
}
.action-buttons {
    display: flex;
    gap: 10px;
}
.btn-accept, .btn-cancel, .btn-complete {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
}
.btn-accept {
    background: #4caf50;
    color: white;
}
.btn-accept:hover {
    background: #45a049;
}
.btn-complete {
    background: #2196f3;
    color: white;
}
.btn-complete:hover {
    background: #0b7dda;
}
.btn-cancel {
    background: #f44336;
    color: white;
}
.btn-cancel:hover {
    background: #da190b;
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
    .tabs {
        flex-wrap: wrap;
    }
    .tab-btn {
        padding: 8px 16px;
        font-size: 14px;
    }
    .bookings-table {
        font-size: 12px;
    }
    th, td {
        padding: 10px;
    }
    .action-buttons {
        flex-direction: column;
        gap: 5px;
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
            <li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
            <li><a href="booking.php" class="active"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
        </ul>
        <a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h1><i class="fa fa-book"></i> Booking Management</h1>
        
        <div class="stats">
            <div class="stat-card">
                <i class="fa fa-ticket"></i>
                <h3><?php echo $total_all; ?></h3>
                <p>Total Orders & Bookings</p>
            </div>
            <div class="stat-card">
                <i class="fa fa-clock"></i>
                <h3><?php echo $total_pending; ?></h3>
                <p>Pending Requests</p>
            </div>
            <div class="stat-card">
                <i class="fa fa-check-circle"></i>
                <h3><?php echo ($total_bookings - $pendingBookings) + ($total_orders - $pendingOrders); ?></h3>
                <p>Completed</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="movie-bookings">🎬 Movie Ticket Bookings</button>
            <button class="tab-btn" data-tab="checkout-orders">🛒 Checkout Orders</button>
        </div>

        <!-- Movie Bookings Tab -->
        <div class="tab-content active" id="movie-bookings">
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Movie</th>
                            <th>Customer</th>
                            <th>Show Time</th>
                            <th>Tickets</th>
                            <th>Seats</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($bookingsResult) > 0): ?>
                                <?php while($booking = mysqli_fetch_assoc($bookingsResult)): 
                                    $statusClass = '';
                                    switch($booking['status']){
                                        case 'pending': $statusClass = 'status-pending'; break;
                                        case 'accepted': $statusClass = 'status-accepted'; break;
                                        case 'cancelled': $statusClass = 'status-cancelled'; break;
                                    }
                                ?>
                                <tr>
                                    <td>#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($booking['movie_title']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($booking['name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($booking['email']); ?></small><br>
                                        <small><?php echo htmlspecialchars($booking['phone']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($booking['showtime']); ?></td>
                                    <td><?php echo $booking['tickets']; ?></td>
                                    <td><?php echo htmlspecialchars($booking['seats']); ?></td>
                                    <td>₹<?php echo number_format($booking['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if($booking['status'] == 'pending'){ ?>
                                            <a href="booking.php?update_status=<?php echo $booking['id']; ?>&status=accepted" class="btn-accept" onclick="return confirm('Accept this booking?')">
                                                <i class="fa fa-check"></i> Accept
                                            </a>
                                            <a href="booking.php?update_status=<?php echo $booking['id']; ?>&status=cancelled" class="btn-cancel" onclick="return confirm('Cancel this booking?')">
                                                <i class="fa fa-times"></i> Cancel
                                            </a>
                                            <?php } elseif($booking['status'] == 'accepted'){ ?>
                                            <a href="booking.php?update_status=<?php echo $booking['id']; ?>&status=cancelled" class="btn-cancel" onclick="return confirm('Cancel this booking?')">
                                                <i class="fa fa-times"></i> Cancel
                                            </a>
                                            <?php } ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="no-data">
                                        <i class="fa fa-ticket"></i>
                                        <p>No movie ticket bookings found</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
            </div>
        </div>

        <!-- Checkout Orders Tab -->
        <div class="tab-content" id="checkout-orders">
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Address</th>
                            <th>Payment Method</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($ordersResult) > 0): ?>
                                <?php while($order = mysqli_fetch_assoc($ordersResult)): 
                                    $statusClass = '';
                                    switch($order['status']){
                                        case 'pending': $statusClass = 'status-pending'; break;
                                        case 'processing': $statusClass = 'status-processing'; break;
                                        case 'completed': $statusClass = 'status-completed'; break;
                                        case 'cancelled': $statusClass = 'status-cancelled'; break;
                                    }
                                ?>
                                <tr>
                                    <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($order['name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($order['email']); ?></small><br>
                                        <small><?php echo htmlspecialchars($order['phone']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($order['address']); ?><br>
                                        <?php echo htmlspecialchars($order['city']); ?> - <?php echo htmlspecialchars($order['zip']); ?>
                                    </td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if($order['status'] == 'pending'){ ?>
                                            <a href="booking.php?update_order=<?php echo $order['id']; ?>&status=processing" class="btn-accept" onclick="return confirm('Process this order?')">
                                                <i class="fa fa-check"></i> Process
                                            </a>
                                            <a href="booking.php?update_order=<?php echo $order['id']; ?>&status=cancelled" class="btn-cancel" onclick="return confirm('Cancel this order?')">
                                                <i class="fa fa-times"></i> Cancel
                                            </a>
                                            <?php } elseif($order['status'] == 'processing'){ ?>
                                            <a href="booking.php?update_order=<?php echo $order['id']; ?>&status=completed" class="btn-complete" onclick="return confirm('Mark as completed?')">
                                                <i class="fa fa-check-circle"></i> Complete
                                            </a>
                                            <a href="booking.php?update_order=<?php echo $order['id']; ?>&status=cancelled" class="btn-cancel" onclick="return confirm('Cancel this order?')">
                                                <i class="fa fa-times"></i> Cancel
                                            </a>
                                            <?php } ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="no-data">
                                        <i class="fa fa-shopping-cart"></i>
                                        <p>No checkout orders found</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
            </div>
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
        loader.style.opacity=0;
        setTimeout(()=>{
            loader.style.display="none";
            content.style.display="block";
        },1000);
    },2500);
});

// ========== TAB SWITCHING ==========
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(this.dataset.tab).classList.add('active');
    });
});
</script>
</body>
</html>