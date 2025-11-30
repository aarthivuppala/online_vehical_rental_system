include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Step 1: Retrieve and sanitize POST data
    $vehicle_id = intval($_POST['vehicle_id']);
    $type = $_POST['type'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $age = intval($_POST['age']);
    $address = $_POST['address'];
    $aadhaar = $_POST['aadhaar'];
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $driver = isset($_POST['driver']) ? 'yes' : 'no';
    $transaction_number = $_POST['payment_id'];
    $payment_id = $_POST['payment_id'];

    // Step 2: Age validation
    if ($age < 21) {
        echo "You must be at least 21 years old to book.";
        exit();
    }

    // Step 3: Fetch vehicle price
    switch ($type) {
        case 'car':
            $price_query = "SELECT price FROM cars WHERE id = $vehicle_id";
            break;
        case 'bike':
            $price_query = "SELECT price FROM bikes WHERE id = $vehicle_id";
            break;
        case 'eco':
            $price_query = "SELECT price FROM eco_vehicles WHERE id = $vehicle_id";
            break;
        default:
            echo "Invalid vehicle type.";
            exit();
    }

    $price_result = $conn->query($price_query);
    if (!$price_result || $price_result->num_rows === 0) {
        echo "Vehicle not found.";
        exit();
    }

    $vehicle = $price_result->fetch_assoc();
    $price_per_day = $vehicle['price'];

    // Step 4: Calculate duration
    $date1 = new DateTime($from_date);
    $date2 = new DateTime($to_date);
    $interval = $date1->diff($date2);
    $days = $interval->days + 1;

    if ($days <= 0) {
        echo "Invalid booking dates.";
        exit();
    }

    // Step 5: Calculate total cost
    $total_amount = $days * $price_per_day;
    if ($driver == 'yes') {
        $total_amount += $days * 1500; // Driver fee
    }

    // Step 6: Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings 
        (vehicle_id, type, name, phone, email, age, address, aadhaar, pickup, dropoff, from_date, to_date, driver, total_amount, transaction_number, payment_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("issssisssssssdss", 
        $vehicle_id, $type, $name, $phone, $email, $age, $address, $aadhaar, $pickup, $dropoff, $from_date, $to_date, $driver, $total_amount, $transaction_number, $payment_id);

    // Step 7: Execute and redirect
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        header("Location: success.php?booking_id=" . $booking_id);
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
