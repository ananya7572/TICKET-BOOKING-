<?php
require 'config.php';
if(!isset($_SESSION['admin'])) { header('Location: admin_login.php'); exit; }

$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $tno=$_POST['train_number']; $name=$_POST['name'];
    $src=$_POST['source']; $dst=$_POST['destination'];
    $dep=$_POST['departure_time']; $arr=$_POST['arrival_time'];
    $seats=intval($_POST['total_seats']); $fare=floatval($_POST['fare']);
    if(!$tno || !$name) $err='Fill required.';
    else{
        $stmt=$pdo->prepare("INSERT INTO trains(train_number,name,source,destination,departure_time,arrival_time,total_seats,fare) VALUES(?,?,?,?,?,?,?,?)");
        $stmt->execute(array($tno,$name,$src,$dst,$dep,$arr,$seats,$fare));
        $err='<span style="color:green">Train added successfully.</span>';
    }
}
require 'header.php';
?>
<div class="card">
  <h2>Add Train</h2>
  <?php if($err) echo "<div class='small'>$err</div>"; ?>
  <form method="post">
    <div class="form-row">
      <div class="form-group"><label>Train Number</label><input name="train_number" required/></div>
      <div class="form-group"><label>Train Name</label><input name="name" required/></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Source</label><input name="source" required/></div>
      <div class="form-group"><label>Destination</label><input name="destination" required/></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Departure Time</label><input type="time" name="departure_time" required/></div>
      <div class="form-group"><label>Arrival Time</label><input type="time" name="arrival_time" required/></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Total Seats</label><input type="number" name="total_seats" value="100" required/></div>
      <div class="form-group"><label>Fare (₹)</label><input type="number" step="0.01" name="fare" value="100.00" required/></div>
    </div>
    <input type="submit" value="Add Train"/>
  </form>
</div>
<?php require 'footer.php'; ?>
