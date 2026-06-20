<?php
require 'config.php';
if(!isset($_SESSION['user'])){ 
    header('Location: login.php'); 
    exit; 
}
require 'header.php';

// For older PHP versions, replace ?? with isset()
$train_id = isset($_GET['train_id']) ? intval($_GET['train_id']) : 0;
$travel_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// fetch train and available seats
$stmt = $pdo->prepare("SELECT *, 
    (total_seats - IFNULL(
        (SELECT SUM(seats_booked) FROM bookings b 
         WHERE b.train_id=trains.id AND b.travel_date=? AND b.status='CONFIRMED'),0
    )) as available_seats 
    FROM trains WHERE id=?");
$stmt->execute(array($travel_date, $train_id));
$train = $stmt->fetch();
if(!$train){ 
    echo "<div class='card'><p>Train not found.</p></div>"; 
    require 'footer.php'; 
    exit; 
}

$errors = array();
$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $seats = intval($_POST['seats']);
    if($seats <= 0) $errors[] = 'Invalid seats.';
    if($seats > $train['available_seats']) $errors[] = 'Not enough seats available.';
    if(empty($errors)){
        $total = $seats * floatval($train['fare']);
        $stmt = $pdo->prepare("INSERT INTO bookings(user_id,train_id,travel_date,seats_booked,total_amount,status,booking_time) VALUES(?,?,?,?,?,'CONFIRMED',NOW())");
        $stmt->execute(array($_SESSION['user']['id'],$train_id,$travel_date,$seats,$total));
        $success = 'Ticket booking is successful! Go to My Bookings to see your ticket.';
        
        // refresh train data
        $stmt = $pdo->prepare("SELECT (total_seats - IFNULL((SELECT SUM(seats_booked) FROM bookings b WHERE b.train_id=trains.id AND b.travel_date=? AND b.status='CONFIRMED'),0)) as available_seats FROM trains WHERE id=?");
        $stmt->execute(array($travel_date,$train_id));
        $train = $stmt->fetch();
    }
}
?>

<div class="card">
  <h2>Book: <?php echo htmlspecialchars($train['train_number'].' - '.$train['name']); ?></h2>
  <p class="small">From <?php echo htmlspecialchars($train['source']); ?> to <?php echo htmlspecialchars($train['destination']); ?> on <?php echo htmlspecialchars($travel_date); ?></p>
  <p class="small">Available seats: <?php echo max(0,(int)$train['available_seats']); ?> • Fare per seat: ₹<?php echo number_format($train['fare'],2); ?></p>

  <?php if($errors) echo "<div class='small' style='color:#e74c3c'>".implode('<br>',$errors)."</div>"; ?>
  <?php if($success) echo "<div class='small' style='color:var(--success)'>$success</div>"; ?>

  <form method="post">
    <div class="form-row">
      <div class="form-group">
        <label><span class="req required-star">*</span>Seats</label>
        <input required type="number" name="seats" min="1" max="<?php echo max(1,(int)$train['available_seats']); ?>" value="1"/>
      </div>
    </div>
    <input type="submit" value="Confirm Booking"/>
  </form>
</div>

<?php require 'footer.php'; ?>
