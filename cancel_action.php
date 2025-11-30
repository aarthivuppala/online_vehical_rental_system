<?php
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Booking ID missing.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

// Update booking status to 'cancelled' if it is currently 'booked'
$query = "UPDATE bookings SET status = 'cancelled' WHERE id = $booking_id AND status = 'booked'";
$result = $conn->query($query);

if ($result && $conn->affected_rows > 0) {
    echo "✅ Booking cancelled successfully.";
} else {
    echo "❌ Error: Unable to cancel booking or already cancelled.";
}
?>
