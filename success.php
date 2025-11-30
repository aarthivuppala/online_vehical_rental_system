<?php
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Booking ID not found.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

$query = "SELECT b.*, 
            CASE 
                WHEN b.type = 'car' THEN (SELECT CONCAT(name, ' ', model) FROM cars WHERE id = b.vehicle_id)
                WHEN b.type = 'bike' THEN (SELECT CONCAT(name, ' ', model) FROM bikes WHERE id = b.vehicle_id)
                WHEN b.type = 'eco' THEN (SELECT CONCAT(name, ' ', model) FROM eco_vehicles WHERE id = b.vehicle_id)
            END AS vehicle_name,
            CASE 
                WHEN b.type = 'car' THEN (SELECT image FROM cars WHERE id = b.vehicle_id)
                WHEN b.type = 'bike' THEN (SELECT image FROM bikes WHERE id = b.vehicle_id)
                WHEN b.type = 'eco' THEN (SELECT image FROM eco_vehicles WHERE id = b.vehicle_id)
            END AS vehicle_image
          FROM bookings b 
          WHERE b.id = $booking_id";

$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    echo "Booking not found.";
    exit();
}

$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Successful</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #28a745;
            text-align: center;
        }
        .vehicle-details, .user-details {
            margin-top: 30px;
        }
        .vehicle-details img {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            display: block;
            margin: 0 auto;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        td {
            padding: 8px;
        }
        .btns {
            margin-top: 30px;
            text-align: center;
        }
        .btns a {
            text-decoration: none;
            margin: 10px;
            padding: 12px 25px;
            background: #007bff;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btns a:hover {
            background: #0056b3;
        }
        .success-message {
            text-align: center;
            font-size: 20px;
            color: #555;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Booking Successful!</h1>
    <div class="success-message">
        Thank you for booking with us.
    </div>

    <div class="vehicle-details">
        <h2>Vehicle Details:</h2>
        <?php if (!empty($booking['vehicle_image'])) { ?>
            <!-- Display the vehicle image from the 'images' folder -->
            <img src="images/<?php echo htmlspecialchars($booking['vehicle_image']); ?>" alt="Vehicle Image">
        <?php } ?>
        <table>
            <tr>
                <td><strong>Vehicle:</strong></td>
                <td><?php echo htmlspecialchars($booking['vehicle_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Type:</strong></td>
                <td><?php echo htmlspecialchars(ucfirst($booking['type'])); ?></td>
            </tr>
            <tr>
                <td><strong>From:</strong></td>
                <td><?php echo htmlspecialchars($booking['from_date']); ?></td>
            </tr>
            <tr>
                <td><strong>To:</strong></td>
                <td><?php echo htmlspecialchars($booking['to_date']); ?></td>
            </tr>
            <tr>
                <td><strong>Driver:</strong></td>
                <td><?php echo htmlspecialchars(ucfirst($booking['driver'])); ?></td>
            </tr>
            <tr>
                <td><strong>Total Amount:</strong></td>
                <td>₹<?php echo number_format($booking['total_amount'], 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="user-details">
        <h2>User Details:</h2>
        <table>
            <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo htmlspecialchars($booking['name']); ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?php echo htmlspecialchars($booking['phone']); ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo htmlspecialchars($booking['email']); ?></td>
            </tr>
            <tr>
                <td><strong>Pickup:</strong></td>
                <td><?php echo htmlspecialchars($booking['pickup']); ?></td>
            </tr>
            <tr>
                <td><strong>Dropoff:</strong></td>
                <td><?php echo htmlspecialchars($booking['dropoff']); ?></td>
            </tr>
            <tr>
                <td><strong>Transaction No:</strong></td>
                <td><?php echo htmlspecialchars($booking['transaction_number']); ?></td>
            </tr>
            <tr>
                <td><strong>UPI ID:</strong></td>
                <td><?php echo htmlspecialchars($booking['payment_id']); ?></td>
            </tr>
        </table>
    </div>

    <div class="btns">
        <a href="index.html">Back to Home</a>
        <a href="return.php?booking_id=<?php echo $booking['id']; ?>">Return Vehicle</a>
        <a href="cancel.php?booking_id=<?php echo $booking['id']; ?>">Cancel Booking</a>
        <a href="manage_bookings.php">Manage My Bookings</a>
    </div>
</div>

</body>
</html>
