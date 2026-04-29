<?php
include "connection.php";

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($booking_id <= 0){
    die('Invalid booking ID');
}

$query = "SELECT b.*, m.title as movie_title, m.image as movie_image 
          FROM bookings b 
          LEFT JOIN movies m ON b.movie_id = m.id 
          WHERE b.id = $booking_id";
$result = mysqli_query($conn, $query);
$booking = mysqli_fetch_assoc($result);

if(!$booking){
    die('Booking not found');
}

$statusClass = '';
switch($booking['status']){
    case 'pending':
        $statusClass = 'Pending';
        break;
    case 'accepted':
        $statusClass = 'Confirmed';
        break;
    case 'cancelled':
        $statusClass = 'Cancelled';
        break;
}

$imgPath = $booking['movie_image'];
if(strpos($imgPath, 'Upload_Images/') !== false){
    $imgPath = str_replace('Upload_Images/', '', $imgPath);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }
        
        body {
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .ticket {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .ticket-header {
            background: linear-gradient(135deg, #e50914, #b80710);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .ticket-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .ticket-header p {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .ticket-body {
            padding: 30px;
        }
        
        .movie-info {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px dashed #ddd;
            padding-bottom: 20px;
        }
        
        .movie-title {
            font-size: 24px;
            font-weight: bold;
            color: #e50914;
            margin-bottom: 10px;
        }
        
        .booking-id {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .detail {
            border-left: 3px solid #e50914;
            padding-left: 15px;
        }
        
        .detail-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .detail-value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        
        .seats-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        
        .seats {
            font-size: 20px;
            font-weight: bold;
            color: #e50914;
            margin-top: 10px;
        }
        
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .status-confirmed {
            background: #4caf50;
            color: white;
        }
        
        .status-pending {
            background: #ff9800;
            color: white;
        }
        
        .status-cancelled {
            background: #f44336;
            color: white;
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            border-top: 2px dashed #ddd;
            font-size: 12px;
            color: #666;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .print-btn {
                display: none;
            }
        }
        
        .print-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .print-btn:hover {
            background: #b80710;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="ticket-header">
            <h1><i class="fa fa-ticket"></i> STREAMIT</h1>
            <p>Movie Ticket</p>
        </div>
        
        <div class="ticket-body">
            <div class="movie-info">
                <div class="movie-title"><?php echo htmlspecialchars($booking['movie_title']); ?></div>
                <div class="booking-id">Booking ID: #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></div>
            </div>
            
            <div class="details-grid">
                <div class="detail">
                    <div class="detail-label">Customer Name</div>
                    <div class="detail-value"><?php echo htmlspecialchars($booking['name']); ?></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Show Time</div>
                    <div class="detail-value"><?php echo htmlspecialchars($booking['showtime']); ?></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Date</div>
                    <div class="detail-value"><?php echo date('F d, Y', strtotime($booking['created_at'])); ?></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Tickets</div>
                    <div class="detail-value"><?php echo $booking['tickets']; ?> Tickets</div>
                </div>
            </div>
            
            <div class="seats-section">
                <div class="detail-label">Your Seats</div>
                <div class="seats"><?php echo htmlspecialchars($booking['seats']); ?></div>
            </div>
            
            <div style="text-align: center;">
                <div class="detail-label">Total Amount</div>
                <div style="font-size: 24px; font-weight: bold; color: #e50914;">₹<?php echo number_format($booking['total_amount'], 2); ?></div>
                
                <div class="status status-<?php echo strtolower($statusClass); ?>">
                    <i class="fa fa-<?php echo $booking['status'] == 'accepted' ? 'check-circle' : ($booking['status'] == 'pending' ? 'clock' : 'times-circle'); ?>"></i>
                    Status: <?php echo $statusClass; ?>
                </div>
            </div>
            
            <div class="footer">
                <p>Please carry this ticket to the cinema hall</p>
                <p>For any queries, contact support@streamit.com</p>
                <p>This is a computer generated ticket</p>
            </div>
        </div>
        
        <button class="print-btn" onclick="window.print()">
            <i class="fa fa-print"></i> Print Ticket
        </button>
    </div>
</body>
</html>