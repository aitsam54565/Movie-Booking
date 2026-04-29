<?php
session_start();
include 'connection.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $A_name = mysqli_real_escape_string($conn, $_POST['username']);
    $A_password = $_POST['password'];
    
    // Check if admin exists
    $result = mysqli_query($conn, "SELECT * FROM adminpannel WHERE username='$A_name'");
    
    if(mysqli_num_rows($result) > 0){
        $admin = mysqli_fetch_assoc($result);
        
        // Verify password (works for both hashed and plain text)
        if(password_verify($A_password, $admin['password']) || $admin['password'] == $A_password){
            // If password is plain text, update it to hashed version
            if($admin['password'] == $A_password){
                $hashed = password_hash($A_password, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE adminpannel SET password='$hashed' WHERE id=" . $admin['id']);
            }
            
            $_SESSION['admin'] = $A_name;
            echo "
            <script>
            alert('Login Successful! Welcome Admin.');
            window.location.href='dashboard.php';
            </script>
            ";
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jetflix Admin Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>

/* ===== LOADER ===== */
#loader-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    z-index: 9999;
}
.loader-logo img {
    animation: logoPulse 1.5s infinite;
    height: 150px;
    width: 150px;
}
.loader-text {
    display: flex;
    gap: 5px;
    font-size: 30px;
    font-weight: bold;
    color: white;
    margin-top: 20px;
}
.loader-text span {
    opacity: 0;
    animation: letterFade 1.2s forwards;
    color: #E50914;
}
.loader-text span:nth-child(1) { animation-delay: 0s; }
.loader-text span:nth-child(2) { animation-delay: 0.2s; }
.loader-text span:nth-child(3) { animation-delay: 0.4s; }
.loader-text span:nth-child(4) { animation-delay: 0.6s; }
.loader-text span:nth-child(5) { animation-delay: 0.8s; }
.loader-text span:nth-child(6) { animation-delay: 1s; }
.loader-text span:nth-child(7) { animation-delay: 1.2s; }
@keyframes logoPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}
@keyframes letterFade {
    0% { opacity: 0; transform: translateY(20px); }
    50% { opacity: 1; transform: translateY(0); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Page Content - Initially hidden */
#page-content {
    display: none;
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:#000;
background-image:linear-gradient(rgba(0,0,0,.7),rgba(0,0,0,.7)), url("bg.jpg");
background-size:cover;
background-position:center;
color:white;
}

.login-box{
background:rgba(0,0,0,0.85);
padding:40px;
width:400px;
border-radius:12px;
box-shadow:0 0 30px rgba(229,9,20,0.2);
border:1px solid rgba(229,9,20,0.3);
backdrop-filter:blur(10px);
animation: fadeInUp 0.6s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logo{
text-align:center;
margin-bottom:20px;
}

.logo img{
width:80px;
height:80px;
object-fit:contain;
}

.login-box h2{
text-align:center;
color:#e50914;
margin-bottom:25px;
font-size:28px;
font-weight:600;
}

.input-box{
margin-bottom:20px;
position:relative;
}

.input-box input{
width:100%;
padding:14px 15px;
border:none;
outline:none;
background:#222;
color:white;
border-radius:8px;
font-size:14px;
transition:0.3s;
border:1px solid #333;
}

.input-box input:focus{
border-color:#e50914;
box-shadow:0 0 0 3px rgba(229,9,20,0.2);
}

.input-box i{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#aaa;
transition:0.3s;
}

.input-box i:hover{
color:#e50914;
}

.login-btn{
width:100%;
padding:14px;
border:none;
background:#e50914;
color:white;
font-size:16px;
font-weight:600;
border-radius:8px;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}

.login-btn:hover{
background:#b80710;
transform:translateY(-2px);
box-shadow:0 5px 15px rgba(229,9,20,0.4);
}

.extra{
margin-top:20px;
font-size:13px;
color:#888;
text-align:center;
}

.alert {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-error {
    background: rgba(244, 67, 54, 0.2);
    border: 1px solid #f44336;
    color: #f44336;
}

/* Responsive */
@media (max-width: 480px) {
    .login-box {
        width: 90%;
        padding: 30px 20px;
    }
    .login-box h2 {
        font-size: 24px;
    }
}
</style>
</head>
<body>

<!-- ========== LOADER ========== -->
<div id="loader-wrapper">
    <div class="loader-logo"><img src="3D icon.png" alt="Logo"></div>
    <div class="loader-text">
        <span>J</span><span>E</span><span>T</span>
        <span>F</span><span>L</span><span>I</span><span>X</span>
    </div>
</div>

<!-- ========== PAGE CONTENT ========== -->
<div id="page-content">

<div class="login-box">
    <div class="logo">
        <img src="./ChatGPT_Image_Mar_9__2026__10_24_55_AM-removebg-preview.png" alt="Jetflix Logo">
    </div>
    <h2>Admin Login</h2>
    
    <?php if($error): ?>
    <div class="alert alert-error">
        <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <form action="" method="post">
        <div class="input-box">
            <input type="text" placeholder="Enter your username" required name="username">
        </div>
        
        <div class="input-box">
            <input type="password" id="password" placeholder="Enter your password" required name="password">
            <i class="fa-solid fa-eye" id="togglePassword"></i>
        </div>
        
        <button class="login-btn" name="login">Login</button>
    </form>
    
    <div class="extra">
        <i class="fa fa-shield-alt"></i> Only authorized admins allowed
    </div>
</div>

</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load", function(){
    const loader = document.getElementById("loader-wrapper");
    const content = document.getElementById("page-content");
    setTimeout(()=>{
        loader.style.transition = "opacity 1s";
        loader.style.opacity = 0;
        setTimeout(()=>{
            loader.style.display = "none";
            content.style.display = "block";
        }, 1000);
    }, 2500);
});

// ========== TOGGLE PASSWORD ==========
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

if(toggle && password){
    toggle.addEventListener("click", function(){
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        this.classList.toggle("fa-eye-slash");
    });
}
</script>

</body>
</html>