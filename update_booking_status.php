<?php
include "connection.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
$status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

$validStatus = ['pending', 'accepted', 'cancelled'];
if(!in_array($status, $validStatus)){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid status']);
    exit;
}

if($booking_id <= 0){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid booking ID']);
    exit;
}

// Update booking status
$updateQuery = "UPDATE bookings SET status = '$status' WHERE id = $booking_id";

if(mysqli_query($conn, $updateQuery)){
    // Get booking details for email notification
    $bookingQuery = "SELECT b.*, m.title as movie_title 
                     FROM bookings b 
                     LEFT JOIN movies m ON b.movie_id = m.id 
                     WHERE b.id = $booking_id";
    $bookingResult = mysqli_query($conn, $bookingQuery);
    $booking = mysqli_fetch_assoc($bookingResult);
    
    // Send email notification (optional)
    if($booking && $booking['email']){
        $to = $booking['email'];
        $subject = "Booking Status Update - Your Ticket Booking";
        
        if($status == 'accepted'){
            $message = "Dear " . $booking['name'] . ",\n\n";
            $message .= "Your booking has been ACCEPTED! 🎉\n\n";
            $message .= "Booking Details:\n";
            $message .= "Movie: " . $booking['movie_title'] . "\n";
            $message .= "Show Time: " . $booking['showtime'] . "\n";
            $message .= "Seats: " . $booking['seats'] . "\n";
            $message .= "Tickets: " . $booking['tickets'] . "\n";
            $message .= "Total Amount: ₹" . number_format($booking['total_amount'], 2) . "\n\n";
            $message .= "Thank you for choosing STREAMIT! Enjoy your movie. 🍿\n";
            $message .= "Booking ID: #" . $booking['id'];
        } elseif($status == 'cancelled'){
            $message = "Dear " . $booking['name'] . ",\n\n";
            $message .= "We regret to inform you that your booking has been CANCELLED.\n\n";
            $message .= "Booking ID: #" . $booking['id'] . "\n";
            $message .= "Movie: " . $booking['movie_title'] . "\n\n";
            $message .= "For any queries, please contact our support team.\n";
            $message .= "We apologize for any inconvenience caused.";
        }
        
        $headers = "From: noreply@streamit.com\r\n";
        $headers .= "Reply-To: support@streamit.com\r\n";
        
        // Uncomment to enable email sending
        // mail($to, $subject, $message, $headers);
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Booking status updated successfully']);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Database error: ' . mysqli_error($conn)]);
}
?>