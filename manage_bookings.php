<?php
include 'db.php';

// Fetch all bookings with status
$query = "SELECT * FROM bookings";
$result = $conn->query($query);

if (!$result) {
    die("Error fetching bookings: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        button { padding: 8px 12px; background-color: #f44336; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #d32f2f; }
        .status-booked { color: green; }
        .status-returned { color: blue; }
        .status-cancelled { color: red; }
    </style>
</head>
<body>

<h1>Manage Bookings</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Vehicle ID</th>
        <th>Vehicle Type</th> <!-- Added -->
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['vehicle_id']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($row['type'])); ?></td> <!-- New column for type -->
            <td class="status-<?php echo strtolower($row['status']); ?>">
                <?php echo ucfirst($row['status']); ?>
            </td>
            <td>
                <?php if ($row['status'] == 'booked') { ?>
                    <a href="return.php?booking_id=<?php echo $row['id']; ?>">
                        <button>Mark as Returned</button>
                    </a>
                    <a href="cancel.php?booking_id=<?php echo $row['id']; ?>">
                        <button>Cancel Booking</button>
                    </a>
                <?php } elseif ($row['status'] == 'returned') { ?>
                    <span>Vehicle Returned</span>
                <?php } elseif ($row['status'] == 'cancelled') { ?>
                    <span>Booking Cancelled</span>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
