<?php
session_start();
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Invalid access. Booking ID missing.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking details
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

// Generate OTP
if (!isset($_SESSION['generatedOtp'])) {
    $_SESSION['generatedOtp'] = rand(1000, 9999);
}
$otp = $_SESSION['generatedOtp'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp']) && isset($_POST['rating'])) {
    $userOtp = $_POST['otp'];
    $userRating = intval($_POST['rating']);
    $correctOtp = $_SESSION['generatedOtp'];

    if ($userOtp == $correctOtp) {
        // Update booking status
        $updateQuery = "UPDATE bookings SET status = 'returned' WHERE id = $booking_id";
        $updateResult = $conn->query($updateQuery);

        unset($_SESSION['generatedOtp']); // Clear OTP after use

        if ($updateResult) {
            echo "<h2 style='color:green;'>✅ Vehicle returned successfully! Thank you for your rating.</h2>";
            echo "<p><a href='manage_bookings.php'>Go Back to Manage Bookings</a></p>";
        } else {
            echo "<h2 style='color:red;'>❌ Error updating booking status.</h2>";
        }
    } else {
        echo "<h2 style='color:red;'>❌ Invalid OTP. Please try again.</h2>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Vehicle</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; padding: 30px; }
        .card { background: #fff; padding: 30px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        img { width: 250px; margin: 20px 0; border-radius: 10px; }
        .rating-stars { font-size: 30px; cursor: pointer; color: #ccc; transition: 0.3s; }
        .rating-stars.selected, .rating-stars:hover, .rating-stars.hovered { color: gold; }
        .submit-rating, .button { margin-top: 15px; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .submit-rating { background-color: #007bff; color: white; }
        .button { background-color: #28a745; color: white; }
        .success { color: green; margin-top: 15px; }
        .error { color: red; margin-top: 15px; }
        input[type="text"] { padding: 10px; font-size: 16px; width: 80%; margin-top: 10px; border-radius: 5px; border: 1px solid #aaa; }
    </style>
</head>
<body>

<div class="card">
    <h2>Return Vehicle</h2>

    <p><strong>Name:</strong> <?php echo htmlspecialchars($data['name']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($data['phone']); ?></p>

    <img src="images/<?php echo htmlspecialchars($data['vehicle_image']); ?>" alt="Vehicle Image">
    <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($data['vehicle_name'] . ' ' . $data['vehicle_model']); ?></p>
    <p><strong>From:</strong> <?php echo htmlspecialchars($data['from_date']); ?></p>
    <p><strong>To:</strong> <?php echo htmlspecialchars($data['to_date']); ?></p>

    <div class="rating">
        <h3>Rate your experience:</h3>
        <div id="stars">
            <span class="rating-stars" data-star="1">&#9733;</span>
            <span class="rating-stars" data-star="2">&#9733;</span>
            <span class="rating-stars" data-star="3">&#9733;</span>
            <span class="rating-stars" data-star="4">&#9733;</span>
            <span class="rating-stars" data-star="5">&#9733;</span>
        </div>
    </div>

    <form method="post" action="">
        <input type="hidden" name="rating" id="ratingValue" value="0">
        <h3>Enter OTP to confirm return</h3>
        <div>Your OTP: <strong id="otpCode"><?php echo $otp; ?></strong></div>
        <input type="text" name="otp" placeholder="Enter OTP here" required>
        <br>
        <button type="submit" class="button">Verify & Return Vehicle</button>
    </form>

    <p id="ratingResult" class=""></p>
</div>

<script>
    let selectedRating = 0;
    const stars = document.querySelectorAll('.rating-stars');

    stars.forEach((star, index) => {
        star.addEventListener('mouseover', () => highlightStars(index));
        star.addEventListener('mouseout', resetStars);
        star.addEventListener('click', () => selectStars(index));
    });

    function highlightStars(index) {
        stars.forEach((star, i) => {
            star.classList.toggle('hovered', i <= index);
        });
    }

    function resetStars() {
        stars.forEach((star, i) => {
            star.classList.remove('hovered');
            star.classList.toggle('selected', i < selectedRating);
        });
    }

    function selectStars(index) {
        selectedRating = index + 1;
        document.getElementById('ratingValue').value = selectedRating;
        stars.forEach((star, i) => {
            star.classList.toggle('selected', i <= index);
        });

        document.getElementById('ratingResult').innerText = "⭐ You selected " + selectedRating + " star(s).";
        document.getElementById('ratingResult').className = "success";
    }
</script>

</body>
</html>
