<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $train_name = trim($_POST['train_name']);
    $train_no = trim($_POST['train_no']);
    $source = trim($_POST['source']);
    $destination = trim($_POST['destination']);
    $travel_date = $_POST['travel_date'];
    $seat_type = $_POST['seat_type'];
    $user_id = $_SESSION['user_id'];

    $stmt = $con->prepare("INSERT INTO bookings (user_id, train_name, train_no, source, destination, travel_date, seat_type, status)
                           VALUES (?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
    $stmt->bind_param("issssss", $user_id, $train_name, $train_no, $source, $destination, $travel_date, $seat_type);

    if ($stmt->execute()) {
        $success = "Train booked successfully!";
    } else {
        $error = "Booking failed! Try again.";
    }
}

$result = $con->prepare("SELECT train_name, train_no, source, destination, travel_date, seat_type, status FROM bookings WHERE user_id = ?");
$result->bind_param("i", $_SESSION['user_id']);
$result->execute();
$bookings = $result->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Train Booking</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
    <a href="logout.php" class="btn">Logout</a>

    <h3>Book Your Train</h3>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form action="" method="POST">
        <input type="text" name="train_name" placeholder="Train Name" required>
        <input type="text" name="train_no" placeholder="Train Number" required>
        <input type="text" name="source" placeholder="Source Station" required>
        <input type="text" name="destination" placeholder="Destination Station" required>
        <input type="date" name="travel_date" required>
        <select name="seat_type" required>
            <option value="">Select Seat Type</option>
            <option value="Sleeper">Sleeper</option>
            <option value="AC 3-Tier">AC 3-Tier</option>
            <option value="AC 2-Tier">AC 2-Tier</option>
            <option value="First Class">First Class</option>
        </select>
        <button type="submit">Book Now</button>
    </form>

    <h3>Your Bookings</h3>
    <table border="1" width="100%">
        <tr>
            <th>Train Name</th>
            <th>Train No</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Date</th>
            <th>Seat</th>
            <th>Status</th>
        </tr>
        <?php while($row = $bookings->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['train_name']; ?></td>
            <td><?php echo $row['train_no']; ?></td>
            <td><?php echo $row['source']; ?></td>
            <td><?php echo $row['destination']; ?></td>
            <td><?php echo $row['travel_date']; ?></td>
            <td><?php echo $row['seat_type']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
