<?php
include 'db.php';

if (!isset($_GET['booking_id'])) {
    echo "Invalid access. Booking ID missing.";
    exit();
}

$booking_id = intval($_GET['booking_id']);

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
    <title>Cancel Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 30px;
        }
        .card {
            background: #fff;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        img {
            width: 250px;
            margin: 20px 0;
            border-radius: 10px;
        }
        .otp-section {
            margin-top: 30px;
        }
        .otp-box {
            background: #e2e6ea;
            padding: 10px;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        input[type="text"] {
            padding: 10px;
            font-size: 16px;
            width: 80%;
            border-radius: 5px;
            margin-top: 10px;
            border: 1px solid #aaa;
        }
        .button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #dc3545;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        .success {
            color: green;
            margin-top: 15px;
        }
        .error {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Cancel Booking</h2>

    <p><strong>Name:</strong> <?php echo htmlspecialchars($data['name']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($data['phone']); ?></p>

    <img src="images/<?php echo htmlspecialchars($data['vehicle_image']); ?>" alt="Vehicle Image">
    <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($data['vehicle_name'] . ' ' . $data['vehicle_model']); ?></p>
    <p><strong>From:</strong> <?php echo htmlspecialchars($data['from_date']); ?></p>
    <p><strong>To:</strong> <?php echo htmlspecialchars($data['to_date']); ?></p>

    <div class="otp-section">
        <h3>Confirm Cancellation</h3>
        <div class="otp-box">Your OTP: <span id="otpCode"></span></div>

        <input type="text" id="otpInput" placeholder="Enter OTP to confirm cancel">
        <br>
        <button class="button" onclick="verifyOtp()">Cancel Booking</button>

        <div id="otpResult" class=""></div>
    </div>
</div>

<script>
    const generatedOtp = Math.floor(1000 + Math.random() * 9000);
    document.getElementById("otpCode").innerText = generatedOtp;

    function verifyOtp() {
        const input = document.getElementById("otpInput").value;
        const result = document.getElementById("otpResult");

        if (input == generatedOtp) {
            // Ajax request to cancel booking
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "cancel_action.php?booking_id=<?php echo $booking_id; ?>", true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    result.innerText = xhr.responseText;
                    result.className = "success";
                } else {
                    result.innerText = "❌ Error cancelling booking.";
                    result.className = "error";
                }
            };
            xhr.send();
        } else {
            result.innerText = "❌ Incorrect OTP. Please try again.";
            result.className = "error";
        }
    }
</script>

</body>
</html>
