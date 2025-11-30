<?php
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Invalid access. Booking ID missing.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

// Query with joins for all vehicle types
$query = "SELECT b.*, 
            COALESCE(c.name, bk.name, e.name) AS vehicle_name,
            COALESCE(c.model, bk.model, e.model) AS vehicle_model,
            COALESCE(c.image, bk.image, e.image) AS vehicle_image
          FROM bookings b
          LEFT JOIN cars c ON b.type = 'car' AND b.vehicle_id = c.id
          LEFT JOIN bikes bk ON b.type = 'bike' AND b.vehicle_id = bk.id
          LEFT JOIN eco_vehicles e ON b.type = 'eco' AND b.vehicle_id = e.id
          WHERE b.id = $booking_id";

$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    echo "Booking not found.";
    exit();
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking Successful</title>
  <style>
    body {
      font-family: Arial;
      background: #f0f0f0;
      padding: 20px;
      text-align: center;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      display: inline-block;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    img {
      max-width: 300px;
      border-radius: 10px;
    }
    a.button {
      display: inline-block;
      margin: 10px;
      text-decoration: none;
      background: #28a745;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
    }
    .danger { background-color: #dc3545; }
    .secondary { background-color: #007bff; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Booking Successful!</h2>
    <p>Thank you for booking with us.</p>

    <h3>Vehicle Details:</h3>
    <img src="images/<?php echo htmlspecialchars($data['vehicle_image']); ?>" alt="Vehicle Image">
    <p><strong><?php echo htmlspecialchars($data['vehicle_name'] . ' ' . $data['vehicle_model']); ?></strong></p>
    <p>From: <?php echo htmlspecialchars($data['from_date']); ?></p>
    <p>To: <?php echo htmlspecialchars($data['to_date']); ?></p>
    <p>Total Amount: ₹<?php echo htmlspecialchars($data['total_amount']); ?></p>

    <h3>User Details:</h3>
    <p>Name: <?php echo htmlspecialchars($data['name']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($data['phone']); ?></p>
    <p>Email: <?php echo htmlspecialchars($data['email']); ?></p>

    <a class="button secondary" href="index.html">Back to Home</a>
    <a class="button" href="return.php?booking_id=<?php echo $data['id']; ?>">Return Vehicle</a>
    <a class="button danger" href="cancel.php?booking_id=<?php echo $data['id']; ?>" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel Booking</a>
  </div>
</body>
</html>
