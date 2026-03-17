<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>
<div class="container">
    <h2>Dashboard</h2>
    <a href="book.php"><button>Book Travel</button></a>
    <a href="mybookings.php"><button>My Bookings</button></a>
    <a href="logout.php"><button>Logout</button></a>
</div>