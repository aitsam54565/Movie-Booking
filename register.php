<?php
include "../admin/connection.php";

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if(empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password)){
        $error = "All fields are required!";
    } elseif($password != $confirm_password){
        $error = "Passwords do not match!";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    } else {
        // Check if username or email already exists
        $checkQuery = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $checkResult = mysqli_query($conn, $checkQuery);
        
        if(mysqli_num_rows($checkResult) > 0){
            $error = "Username or email already exists!";
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insertQuery = "INSERT INTO users (first_name, last_name, username, email, password) 
                           VALUES ('$first_name', '$last_name', '$username', '$email', '$hashed_password')";
            
            if(mysqli_query($conn, $insertQuery)){
                $success = "Registration successful! You can now login.";
                // Clear form
                $_POST = array();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - JetFlix</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: url('./01.webp') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    position: relative;
}

/* Add dark overlay for better readability */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.2);
    z-index: 0;
}

.register-container {
    background: rgba(0, 0, 0, 0.95);
    border-radius: 20px;
    padding: 50px;
    max-width: 600px;
    width: 100%;
    border: 1px solid rgba(229, 9, 20, 0.3);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
    animation: fadeIn 0.5s ease;
    position: relative;
    z-index: 1;
    backdrop-filter: blur(10px);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logo {
    text-align: center;
    margin-bottom: 30px;
}

.logo h1 {
    font-size: 36px;
    color: #e50914;
    font-weight: bold;
}

.logo p {
    color: #888;
    font-size: 14px;
    margin-top: 5px;
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #ddd;
    font-size: 13px;
    font-weight: 500;
}

.form-group label i {
    margin-right: 8px;
    color: #e50914;
}

.form-group input {
    width: 100%;
    padding: 14px 16px;
    background: rgba(26, 26, 26, 0.9);
    border: 1px solid #333;
    border-radius: 10px;
    color: white;
    font-size: 15px;
    transition: all 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #e50914;
    box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.2);
}

.register-btn {
    width: 100%;
    background: linear-gradient(135deg, #e50914, #b80710);
    border: none;
    padding: 16px;
    border-radius: 50px;
    color: white;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 15px;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(229, 9, 20, 0.4);
}

.login-link {
    text-align: center;
    margin-top: 25px;
    color: #888;
    font-size: 14px;
}

.login-link a {
    color: #e50914;
    text-decoration: none;
    font-weight: 600;
}

.login-link a:hover {
    text-decoration: underline;
}

.alert {
    padding: 12px 15px;
    border-radius: 10px;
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

.alert-success {
    background: rgba(76, 175, 80, 0.2);
    border: 1px solid #4caf50;
    color: #4caf50;
}

small {
    display: block;
    margin-top: 5px;
    color: #888;
    font-size: 11px;
}

/* Responsive */
@media (max-width: 768px) {
    .register-container {
        padding: 30px 25px;
        max-width: 500px;
    }
    
    .logo h1 {
        font-size: 32px;
    }
    
    .form-group input {
        padding: 12px 14px;
        font-size: 14px;
    }
    
    .register-btn {
        padding: 14px;
        font-size: 16px;
    }
}

@media (max-width: 600px) {
    .register-container {
        padding: 25px 20px;
        max-width: 450px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .logo h1 {
        font-size: 28px;
    }
}

@media (max-width: 480px) {
    .register-container {
        padding: 20px;
        max-width: 100%;
    }
}
</style>
</head>
<body>
<div class="register-container">
    <div class="logo">
        <h1>JETFLIX</h1>
        <p>Create your account</p>
    </div>
    
    <?php if($error): ?>
    <div class="alert alert-error">
        <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <?php if($success): ?>
    <div class="alert alert-success">
        <i class="fa fa-check-circle"></i> <?php echo $success; ?>
        <div style="margin-top: 10px;">
            <a href="login.php" style="color: #4caf50;">Click here to login</a>
        </div>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label><i class="fa fa-user"></i> First Name</label>
                <input type="text" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label><i class="fa fa-user"></i> Last Name</label>
                <input type="text" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" required>
            </div>
        </div>
        
        <div class="form-group">
            <label><i class="fa fa-at"></i> Username *</label>
            <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label><i class="fa fa-envelope"></i> Email *</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label><i class="fa fa-lock"></i> Password *</label>
            <input type="password" name="password" required>
            <small><i class="fa fa-info-circle"></i> Minimum 6 characters</small>
        </div>
        
        <div class="form-group">
            <label><i class="fa fa-lock"></i> Confirm Password *</label>
            <input type="password" name="confirm_password" required>
        </div>
        
        <button type="submit" class="register-btn">
            <i class="fa fa-user-plus"></i> Register
        </button>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </form>
</div>
</body>
</html>