<?php
require 'config.php';
if(!isset($_SESSION['user'])){ 
    header('Location: login.php'); 
    exit; 
}
require 'header.php';

$uid = $_SESSION['user']['id'];
if(isset($_GET['cancel']) && is_numeric($_GET['cancel'])){
    $id = intval($_GET['cancel']);
    $stmt = $pdo->prepare("UPDATE bookings SET status='CANCELLED' WHERE id=? AND user_id=?");
    $stmt->execute(array($id, $uid));
}

$stmt = $pdo->prepare("SELECT b.*, t.train_number, t.name as train_name 
                       FROM bookings b 
                       JOIN trains t ON b.train_id=t.id 
                       WHERE b.user_id=? 
                       ORDER BY b.booking_time DESC");
$stmt->execute(array($uid));
$bookings = $stmt->fetchAll();
?>

<div class="card">
  <h2>My Bookings</h2>
  <?php if(!$bookings){ ?>
    <p class="small">No bookings yet.</p>
  <?php } else { ?>
    <table class="table">
      <thead>
        <tr><th>Train</th><th>Date</th><th>Seats</th><th>Amount</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach($bookings as $b){ ?>
        <tr>
          <td><?php echo htmlspecialchars($b['train_number'].' - '.$b['train_name']); ?></td>
          <td><?php echo htmlspecialchars($b['travel_date']); ?></td>
          <td><?php echo htmlspecialchars($b['seats_booked']); ?></td>
          <td>₹<?php echo number_format($b['total_amount'],2); ?></td>
          <td><?php echo $b['status']; ?></td>
          <td>
            <?php if($b['status']=='CONFIRMED'){ ?>
              <a href="mybookings.php?cancel=<?php echo $b['id']; ?>" onclick="return confirm('Are you sure you want to cancel?')">Cancel</a>
            <?php } else { ?> - <?php } ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  <?php } ?>
</div>

<?php require 'footer.php'; ?>
