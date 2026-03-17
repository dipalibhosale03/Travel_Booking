<?php
session_start();
include 'config.php';

if(isset($_POST['book'])){
    $dest = $_POST['destination'];
    $date = $_POST['date'];
    $persons = $_POST['persons'];
    $uid = $_SESSION['user_id'];

    $conn->query("INSERT INTO bookings(user_id,destination,travel_date,persons)
                  VALUES('$uid','$dest','$date','$persons')");

    echo "Booking Successful!";
}
?>
<form method="POST" class="container">
    <h2>Book Travel</h2>
    <input type="text" name="destination" placeholder="Destination">
    <input type="date" name="date">
    <input type="number" name="persons" placeholder="Persons">
    <button name="book">Book Now</button>
</form>