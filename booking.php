<?php
include 'db.php';

// Fetch vehicle details based on the vehicle_id passed through the query string
if (!isset($_GET['vehicle_id']) || !isset($_GET['type'])) {
    echo "Vehicle details not found.";
    exit();
}

$vehicle_id = intval($_GET['vehicle_id']);
$type = $_GET['type'];

$query = "";
switch ($type) {
    case 'car':
        $query = "SELECT * FROM cars WHERE id = $vehicle_id";
        break;
    case 'bike':
        $query = "SELECT * FROM bikes WHERE id = $vehicle_id";
        break;
    case 'eco':
        $query = "SELECT * FROM eco_vehicles WHERE id = $vehicle_id";
        break;
    default:
        echo "Invalid vehicle type.";
        exit();
}

$result = $conn->query($query);
if (!$result || $result->num_rows === 0) {
    echo "Vehicle not found.";
    exit();
}

$vehicle = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Vehicle</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            margin-top: 50px;
            width: 400px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
        }
        input, select {
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            padding: 12px;
            background-color: #5c6bc0;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #3949ab;
        }
        .amount-details {
            margin-top: 20px;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
    </style>
    <script>
        function calculateTotal() {
            const fromDate = new Date(document.getElementById('from_date').value);
            const toDate = new Date(document.getElementById('to_date').value);
            const driverRequired = document.getElementById('driver').checked;
            const pricePerDay = <?php echo $vehicle['price']; ?>;
            const driverChargePerDay = 1500;

            if (fromDate && toDate && toDate >= fromDate) {
                const timeDiff = toDate - fromDate;
                const days = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // include same day

                let total = pricePerDay * days;
                if (driverRequired) {
                    total += driverChargePerDay * days;
                }

                document.getElementById('total_days').innerText = days;
                document.getElementById('total_amount').innerText = total;
                document.getElementById('calculated_days').value = days;
                document.getElementById('calculated_amount').value = total;
            }
        }

        function validateAge() {
            const age = document.getElementById('age').value;
            if (age < 21) {
                alert('You must be at least 21 years old to book a vehicle.');
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Book <?php echo htmlspecialchars($vehicle['name'] . ' ' . $vehicle['model']); ?></h2>
    <form action="book.php" method="POST" onsubmit="return validateAge();">
        <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['id']; ?>">
        <input type="hidden" name="type" value="<?php echo $type; ?>">
        <input type="hidden" id="calculated_days" name="calculated_days" value="">
        <input type="hidden" id="calculated_amount" name="calculated_amount" value="">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" required>

        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>

        <label for="aadhaar">Aadhaar Number:</label>
        <input type="text" id="aadhaar" name="aadhaar" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="pickup">Pickup Location:</label>
        <input type="text" id="pickup" name="pickup" required>

        <label for="dropoff">Dropoff Location:</label>
        <input type="text" id="dropoff" name="dropoff" required>

        <label for="from_date">From Date:</label>
        <input type="date" id="from_date" name="from_date" required onchange="calculateTotal();">

        <label for="to_date">To Date:</label>
        <input type="date" id="to_date" name="to_date" required onchange="calculateTotal();">

        <label for="driver">Need Driver?</label>
        <input type="checkbox" id="driver" name="driver" onchange="calculateTotal();">

        <div class="amount-details">
            <p><strong>Total Days:</strong> <span id="total_days">0</span></p>
            <p><strong>Total Amount: ₹</strong><span id="total_amount">0</span></p>
        </div>

        <label for="payment_id">Enter UPI Transaction ID:</label>
        <input type="text" id="payment_id" name="payment_id" required>

        <button type="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>
