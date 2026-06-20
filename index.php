<?php
require 'config.php';
require 'header.php';

// For older PHP versions, replace null coalescing ?? with isset()
$source = isset($_GET['source']) ? $_GET['source'] : '';
$dest   = isset($_GET['destination']) ? $_GET['destination'] : '';
$date   = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$params = array($date); // use array() for older PHP
$sql = "SELECT t.*, 
    (t.total_seats - IFNULL(
        (SELECT SUM(seats_booked) FROM bookings b 
         WHERE b.train_id=t.id AND b.travel_date=? AND b.status='CONFIRMED'),0
    )) as available_seats 
    FROM trains t";

$where = array();
if($source){ 
    $where[] = "source LIKE ?"; 
    $params[] = "%$source%"; 
}
if($dest){ 
    $where[] = "destination LIKE ?"; 
    $params[] = "%$dest%"; 
}
if($where) $sql .= " WHERE " . implode(' AND ', $where);

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$trains = $stmt->fetchAll();
?>

<div class="card">
  <h2>Search Trains</h2>
  <form method="get">
    <div class="form-row">
      <div class="form-group">
        <label>Source</label>
        <input name="source" placeholder="From" value="<?php echo htmlspecialchars($source); ?>"/>
      </div>
      <div class="form-group">
        <label>Destination</label>
        <input name="destination" placeholder="To" value="<?php echo htmlspecialchars($dest); ?>"/>
      </div>
      <div class="form-group">
        <label>Date</label>
        <input required type="date" name="date" value="<?php echo htmlspecialchars($date); ?>"/>
      </div>
    </div>
    <input type="submit" value="Search"/>
  </form>
</div>

<div class="card">
  <h3>Available Trains</h3>
  <?php if(!$trains){ ?>
    <p class="small">No trains found.</p>
  <?php } else { ?>
    <table class="table">
      <thead>
        <tr><th>Train</th><th>From</th><th>To</th><th>Dep</th><th>Arr</th><th>Fare</th><th>Seats</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach($trains as $t){ ?>
          <tr>
            <td><?php echo htmlspecialchars($t['train_number'].' - '.$t['name']); ?></td>
            <td><?php echo htmlspecialchars($t['source']); ?></td>
            <td><?php echo htmlspecialchars($t['destination']); ?></td>
            <td><?php echo substr($t['departure_time'],0,5); ?></td>
            <td><?php echo substr($t['arrival_time'],0,5); ?></td>
            <td>₹<?php echo number_format($t['fare'],2); ?></td>
            <td><?php echo max(0,(int)$t['available_seats']); ?></td>
            <td>
              <?php if(isset($_SESSION['user'])){ ?>
                <a href="book.php?train_id=<?php echo $t['id']; ?>&date=<?php echo htmlspecialchars($date); ?>">Book</a>
              <?php } else { ?>
                <a href="login.php">Login to Book</a>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  <?php } ?>
</div>

<?php require 'footer.php'; ?>
