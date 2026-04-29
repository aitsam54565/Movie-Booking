<?php
include "connection.php";


// Check if form was submitted
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: movies.php');
    exit;
}

// Get form data
$movie_id = isset($_POST['movie_id']) ? intval($_POST['movie_id']) : 0;
$name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, $_POST['phone']) : '';
$showtime = isset($_POST['showtime']) ? mysqli_real_escape_string($conn, $_POST['showtime']) : '';
$tickets = isset($_POST['tickets']) ? intval($_POST['tickets']) : 0;
$selected_seats = isset($_POST['selected_seats']) ? mysqli_real_escape_string($conn, $_POST['selected_seats']) : '';
$total_amount = isset($_POST['total_amount']) ? floatval($_POST['total_amount']) : 0;
$special_requests = isset($_POST['special_requests']) ? mysqli_real_escape_string($conn, $_POST['special_requests']) : '';

// Validate data
if($movie_id <= 0 || empty($name) || empty($email) || empty($phone) || empty($showtime) || $tickets <= 0 || empty($selected_seats)){
    echo "<script>
        alert('Please fill all required fields!');
        window.location.href = 'booking.php?movie_id=$movie_id';
    </script>";
    exit;
}

// Check if seats are already booked (double-check to prevent double booking)
$seatsArray = explode(',', $selected_seats);
$bookedCheck = "SELECT seats FROM bookings WHERE movie_id = $movie_id AND status = 'accepted'";
$bookedResult = mysqli_query($conn, $bookedCheck);
$bookedSeats = [];

while($row = mysqli_fetch_assoc($bookedResult)){
    $seats = explode(',', $row['seats']);
    foreach($seats as $seat){
        $bookedSeats[] = trim($seat);
    }
}

$conflict = false;
$conflictingSeats = [];
foreach($seatsArray as $seat){
    $seat = trim($seat);
    if(in_array($seat, $bookedSeats)){
        $conflict = true;
        $conflictingSeats[] = $seat;
    }
}

if($conflict){
    // Some seats are already booked
    echo "<script>
        alert('Sorry! The following seats are already booked: " . implode(', ', $conflictingSeats) . "\\nPlease select different seats.');
        window.location.href = 'booking.php?movie_id=$movie_id';
    </script>";
    exit;
}

// Insert booking with status 'pending'
$insertQuery = "INSERT INTO bookings (movie_id, name, email, phone, showtime, tickets, seats, total_amount, special_requests, status, created_at) 
                VALUES ($movie_id, '$name', '$email', '$phone', '$showtime', $tickets, '$selected_seats', $total_amount, '$special_requests', 'pending', NOW())";

if(mysqli_query($conn, $insertQuery)){
    $booking_id = mysqli_insert_id($conn);
    
    // Show success message and redirect
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Booking Submitted</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #0a0a0a;
                color: white;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .success-container {
                text-align: center;
                background: #111;
                padding: 40px;
                border-radius: 20px;
                max-width: 500px;
                animation: fadeIn 0.5s;
            }
            .success-icon {
                font-size: 80px;
                color: #4caf50;
                margin-bottom: 20px;
            }
            h2 {
                color: #e50914;
                margin-bottom: 20px;
            }
            .booking-id {
                background: #222;
                padding: 10px;
                border-radius: 8px;
                margin: 20px 0;
                font-size: 20px;
                font-weight: bold;
            }
            .status {
                background: #ff9800;
                color: #000;
                padding: 8px 20px;
                border-radius: 30px;
                display: inline-block;
                margin: 15px 0;
                font-weight: bold;
            }
            .buttons {
                margin-top: 25px;
            }
            .btn {
                display: inline-block;
                padding: 12px 24px;
                margin: 0 10px;
                border-radius: 30px;
                text-decoration: none;
                font-weight: bold;
                transition: 0.3s;
            }
            .btn-primary {
                background: #e50914;
                color: white;
            }
            .btn-secondary {
                background: #222;
                color: white;
            }
            .btn:hover {
                transform: translateY(-2px);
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
        </style>
    </head>
    <body>
        <div class='success-container'>
            <div class='success-icon'>✓</div>
            <h2>Booking Submitted Successfully!</h2>
            <div class='booking-id'>
                Booking ID: #" . str_pad($booking_id, 6, '0', STR_PAD_LEFT) . "
            </div>
            <div class='status'>⏳ Status: Pending</div>
            <p>Your booking is waiting for admin approval.</p>
            <p style='color: #888; font-size: 14px;'>We will notify you via email once confirmed.</p>
            <div class='buttons'>
                <a href='my_bookings.php' class='btn btn-primary'>View My Bookings</a>
                <a href='movies.php' class='btn btn-secondary'>Browse More Movies</a>
            </div>
        </div>
    </body>
    </html>";
} else {
    echo "<script>
        alert('Error submitting booking: " . mysqli_error($conn) . "\\nPlease try again.');
        window.location.href = 'booking.php?movie_id=$movie_id';
    </script>";
}
?>