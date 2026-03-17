<?php
session_start();
include 'config.php';

$uid = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM bookings WHERE user_id='$uid'");
?>
<div class="container">
<h2>My Bookings</h2>
<?php
while($row = $result->fetch_assoc()){
    echo "<p>".$row['destination']." - ".$row['travel_date']." - ".$row['persons']." persons</p>";
}
?>
</div>