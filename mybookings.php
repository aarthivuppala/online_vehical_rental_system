<?php
include 'db.php';

// Assume you search by phone number or email
if (!isset($_GET['phone'])) {
    echo "Phone number required.";
    exit();
}

$phone = $conn->real_escape_string($_GET['phone']);

$query = "SELECT b.*, 
            COALESCE(c.name, bk.name, e.name) AS vehicle_name,
            COALESCE(c.model, bk.model, e.model) AS vehicle_model,
            COALESCE(c.image, bk.image, e.image) AS vehicle_image
          FROM bookings b
          LEFT JOIN cars c ON b.type = 'car' AND b.vehicle_id = c.id
          LEFT JOIN bikes bk ON b.type = 'bike' AND b.vehicle_id = bk.id
          LEFT JOIN eco_vehicles e ON b.type = 'eco' AND b.vehicle_id = e.id
          WHERE b.phone = '$phone'
          ORDER BY b.from_date DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Bookings</title>
  <style>
    body { font-family: Arial; background: #f0f0f0; padding: 20px; }
    .card { background: #fff; margin: 15px; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    img { max-width: 250px; border-radius: 10px; }
    .actions a { margin: 5px; display: inline-block; padding: 8px 12px; border-radius: 5px; text-decoration: none; }
    .return { background-color: #28a745; color: white; }
    .cancel { background-color: #dc3545; color: white; }
  </style>
</head>
<body>

<h2>My Bookings</h2>

<?php while ($row = $result->fetch_assoc()) { ?>
  <div class="card">
    <h3><?php echo htmlspecialchars($row['vehicle_name'] . ' ' . $row['vehicle_model']); ?></h3>
    <img src="images/<?php echo htmlspecialchars($row['vehicle_image']); ?>" alt="Vehicle Image">
    <p><strong>From:</strong> <?php echo htmlspecialchars($row['from_date']); ?></p>
    <p><strong>To:</strong> <?php echo htmlspecialchars($row['to_date']); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
    <div class="actions">
      <?php if ($row['status'] == 'booked') { ?>
        <a class="return" href="return.php?booking_id=<?php echo $row['id']; ?>">Return</a>
        <a class="cancel" href="cancel.php?booking_id=<?php echo $row['id']; ?>" onclick="return confirm('Cancel booking?');">Cancel</a>
      <?php } ?>
    </div>
  </div>
<?php } ?>

</body>
</html>
