<?php
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Invalid access. Booking ID missing.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

// Update status to 'returned'
$query = "UPDATE bookings SET status='returned' WHERE id = $booking_id AND status='booked'";
$result = $conn->query($query);

if ($result && $conn->affected_rows > 0) {
    echo "<h2>Vehicle Returned Successfully</h2><a href='index.html'>Back to Home</a>";
} else {
    echo "<h2>Return Failed or Already Processed</h2><a href='index.html'>Back to Home</a>";
}
?>
