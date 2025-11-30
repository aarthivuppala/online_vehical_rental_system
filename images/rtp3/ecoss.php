<?php
include 'db.php';

// Check availability of eco vehicle
function isAvailable($conn, $vehicle_id) {
  $today = date('Y-m-d');
  $query = "SELECT * FROM bookings 
            WHERE vehicle_id=$vehicle_id 
              AND type='eco' 
              AND status='booked' 
              AND from_date <= '$today' 
              AND to_date >= '$today'";
  $result = $conn->query($query);
  if (!$result) {
    die("Availability check failed: " . $conn->error);
  }
  return $result->num_rows === 0;
}

// Fetch all eco vehicles from the eco_vehicles table
$eco_vehicles = $conn->query("SELECT * FROM eco_vehicles WHERE type='eco'");
if (!$eco_vehicles) {
  die("Failed to fetch eco vehicles: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Eco-Friendly Vehicle Listings</title>
  <style>
    body { font-family: Arial; background: #f0f0f0; padding: 20px; }
    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      display: inline-block;
      margin: 15px;
      padding: 15px;
      width: 280px;
      vertical-align: top;
    }
    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 8px;
    }
    .card h3 { margin: 10px 0; }
    .available { color: green; }
    .unavailable { color: red; }
    button {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
    }
    button:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }
  </style>
</head>
<body>
  <h2>Available Eco-Friendly Vehicles</h2>
  <?php while ($row = $eco_vehicles->fetch_assoc()) {
    $available = isAvailable($conn, $row['id']); ?>
    <div class="card">
      <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="Eco Vehicle">
      <h3><?php echo htmlspecialchars($row['name'] . ' ' . $row['model']); ?></h3>
      <p>Seats: <?php echo htmlspecialchars($row['seats']); ?> | Fuel: <?php echo htmlspecialchars($row['fuel']); ?></p>
      <p>Price: ₹<?php echo number_format($row['price'], 2); ?>/day</p>
      <p>Status: 
        <span class="<?php echo $available ? 'available' : 'unavailable'; ?>">
          <?php echo $available ? 'Available' : 'Booked'; ?>
        </span>
      </p>
      <?php if ($available): ?>
        <form action="booking.html" method="GET">
          <input type="hidden" name="vehicle_id" value="<?php echo $row['id']; ?>">
          <input type="hidden" name="type" value="eco">
          <button type="submit">Book Now</button>
        </form>
      <?php else: ?>
        <button disabled>Not Available</button>
      <?php endif; ?>
    </div>
  <?php } ?>
</body>
</html>
