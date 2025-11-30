<?php
include 'db.php';

// Get data from form
$vehicle_id   = $_POST['vehicle_id'];
$type         = $_POST['type'];
$name         = $_POST['name'];
$age          = $_POST['age'];
$address      = $_POST['address'];
$aadhaar      = $_POST['aadhaar'];
$email        = $_POST['email'];
$phone        = $_POST['phone'];
$pickup       = $_POST['pickup'];
$dropoff      = $_POST['dropoff'];
$from_date    = $_POST['from_date'];
$to_date      = $_POST['to_date'];
$driver       = $_POST['driver'];
$total_amount = $_POST['amount'];
$payment_id   = $_POST['payment_id'];

// Validate type
if (!in_array($type, ['car', 'bike', 'eco'])) {
    die("Invalid vehicle type.");
}

// Prepare SQL query
$stmt = $conn->prepare("INSERT INTO bookings 
    (vehicle_id, type, name, age, address, aadhaar, email, phone, pickup, dropoff, from_date, to_date, driver, total_amount, payment_id, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'booked')");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("ississsssssssds", $vehicle_id, $type, $name, $age, $address, $aadhaar, $email, $phone, $pickup, $dropoff, $from_date, $to_date, $driver, $total_amount, $payment_id);


// Execute and redirect
if ($stmt->execute()) {
    $booking_id = $conn->insert_id;
    header("Location: success.php?booking_id=$booking_id");
    exit();
} else {
    echo "Booking failed: " . $stmt->error;
}
?>
