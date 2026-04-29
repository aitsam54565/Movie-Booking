<?php
include "connection.php";

// Handle message status update
if(isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])){
    $msg_id = intval($_GET['mark_read']);
    mysqli_query($conn, "UPDATE messages SET status = 'read' WHERE id = $msg_id");
    header('Location: messages.php');
    exit;
}

// Handle message deletion
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $msg_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM messages WHERE id = $msg_id");
    header('Location: messages.php');
    exit;
}

// Get all messages
$query = "SELECT * FROM messages ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$total_messages = mysqli_num_rows($result);

// Get unread count
$unreadQuery = "SELECT COUNT(*) as unread FROM messages WHERE status = 'unread'";
$unreadResult = mysqli_query($conn, $unreadQuery);
$unreadCount = mysqli_fetch_assoc($unreadResult)['unread'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages - JetFlix Admin</title>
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

/* ===== MESSAGES TABLE ===== */
.messages-table {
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
th i{
    margin-right:5px;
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
.status-unread {
    background: #ff9800;
    color: #000;
}
.status-read {
    background: #4caf50;
    color: white;
}
.status-replied {
    background: #2196f3;
    color: white;
}
.action-buttons {
    display: flex;
    gap: 10px;
}
.btn-view, .btn-delete {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-view {
    background: #2196f3;
    color: white;
}
.btn-view:hover {
    background: #0b7dda;
    transform: scale(1.05);
}
.btn-delete {
    background: #f44336;
    color: white;
}
.btn-delete:hover {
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

/* ===== MODAL ===== */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 2000;
    justify-content: center;
    align-items: center;
}
.modal-content {
    background: #111;
    border-radius: 20px;
    max-width: 600px;
    width: 90%;
    padding: 30px;
    border: 1px solid #e50914;
    animation: modalFade 0.3s ease;
}
@keyframes modalFade {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #333;
}
.modal-header h3 {
    color: #e50914;
    font-size: 24px;
}
.modal-header h3 i{
    margin-right:10px;
}
.close-modal {
    font-size: 28px;
    cursor: pointer;
    color: #888;
    transition: 0.3s;
}
.close-modal:hover {
    color: #e50914;
    transform: rotate(90deg);
}
.message-detail p {
    margin: 15px 0;
    line-height: 1.6;
    color: #ccc;
}
.message-detail strong {
    color: #e50914;
    min-width: 80px;
    display: inline-block;
}
.message-detail strong i{
    margin-right:8px;
}
.message-detail .message-text {
    background: #1a1a1a;
    padding: 15px;
    border-radius: 10px;
    margin-top: 10px;
}
.modal-buttons {
    margin-top: 20px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}
.mark-read-btn {
    background: #4caf50;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.mark-read-btn:hover {
    background: #45a049;
    transform: translateY(-2px);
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
    .messages-table {
        font-size: 12px;
    }
    th, td {
        padding: 10px;
    }
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    .modal-content {
        padding: 20px;
        width: 95%;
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
            <li><a href="messages.php" class="active"><i class="fa fa-envelope"></i> <span>Message</span></a></li>
            <li><a href="users.php"><i class="fa fa-user"></i> <span>Users</span></a></li>
            <li><a href="booking.php"><i class="fa fa-book"></i> <span>Bookings</span></a></li>
        </ul>
        <a href="logout.php"><button class="logout"><i class="fas fa-sign-out"></i> Logout</button></a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h1><i class="fa fa-envelope"></i> Messages</h1>
        
        <div class="stats">
            <div class="stat-card">
                <i class="fa fa-envelope"></i>
                <h3><?php echo $total_messages; ?></h3>
                <p>Total Messages</p>
            </div>
            <div class="stat-card">
                <i class="fa fa-envelope-open"></i>
                <h3><?php echo $unreadCount; ?></h3>
                <p>Unread Messages</p>
            </div>
        </div>

        <div class="messages-table">
             <table>
                <thead>
                    <tr>
                        <th><i class="fa fa-hashtag"></i> ID</th>
                        <th><i class="fa fa-user"></i> Name</th>
                        <th><i class="fa fa-envelope"></i> Email</th>
                        <th><i class="fa fa-tag"></i> Subject</th>
                        <th><i class="fa fa-calendar"></i> Date</th>
                        <th><i class="fa fa-info-circle"></i> Status</th>
                        <th><i class="fa fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($msg = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $msg['id']; ?></td>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars(substr($msg['subject'], 0, 40)); ?></td>
                            <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $msg['status']; ?>">
                                    <?php echo ucfirst($msg['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-view" onclick="viewMessage(<?php echo $msg['id']; ?>, '<?php echo addslashes($msg['name']); ?>', '<?php echo addslashes($msg['email']); ?>', '<?php echo addslashes($msg['subject']); ?>', '<?php echo addslashes($msg['message']); ?>', '<?php echo $msg['status']; ?>')">
                                        <i class="fa fa-eye"></i> View
                                    </button>
                                    <a href="messages.php?delete=<?php echo $msg['id']; ?>" onclick="return confirm('Are you sure you want to delete this message?')">
                                        <button class="btn-delete"><i class="fa fa-trash"></i> Delete</button>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">
                                <i class="fa fa-envelope"></i>
                                <p>No messages yet</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Message Modal -->
<div id="messageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fa fa-envelope"></i> Message Details</h3>
            <span class="close-modal" onclick="closeModal()">&times;</span>
        </div>
        <div class="message-detail" id="messageDetail">
            <!-- Dynamic content will be inserted here -->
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

// ========== VIEW MESSAGE ==========
function viewMessage(id, name, email, subject, message, status) {
    const modal = document.getElementById('messageModal');
    const detailDiv = document.getElementById('messageDetail');
    
    detailDiv.innerHTML = `
        <p><strong><i class="fa fa-user"></i> Name:</strong> ${escapeHtml(name)}</p>
        <p><strong><i class="fa fa-envelope"></i> Email:</strong> ${escapeHtml(email)}</p>
        <p><strong><i class="fa fa-tag"></i> Subject:</strong> ${escapeHtml(subject)}</p>
        <p><strong><i class="fa fa-calendar"></i> Date:</strong> ${new Date().toLocaleDateString()}</p>
        <div class="message-text">
            <strong><i class="fa fa-comment"></i> Message:</strong><br>
            ${escapeHtml(message).replace(/\n/g, '<br>')}
        </div>
    `;
    
    // Add mark as read button if unread
    if(status === 'unread') {
        detailDiv.innerHTML += `
            <div class="modal-buttons">
                <a href="messages.php?mark_read=${id}" class="mark-read-btn">
                    <i class="fa fa-check-circle"></i> Mark as Read
                </a>
            </div>
        `;
    }
    
    modal.style.display = 'flex';
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('messageModal');
    if(event.target === modal) {
        closeModal();
    }
}

function escapeHtml(text) {
    if(!text) return '';
    let div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

</body>
</html>