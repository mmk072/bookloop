<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>BookLoop - Buy, Sell, Lend & Exchange Books</title>
<link rel='stylesheet' type='text/css' href='style.css'>
<script type='text/javascript' src='script.js'></script>
</head>
<body>
<div class='navbar'>
<a href='index.php' class='logo'>Book<span>Loop</span></a>
<div class='navlinks'>
<a href='index.php'>Home</a>
<?php
if (isset($_SESSION['user'])) {
    echo "<a href='dashboard.php'>Dashboard</a>";
    echo "<a href='addbook.php'>Add Book</a>";
    echo "<a href='mybooks.php'>My Books</a>";
    echo "<a href='myrequests.php'>Requests</a>";
    echo "<a href='logout.php'>Logout (" . $_SESSION['user'] . ")</a>";
} else {
    echo "<a href='signin.php'>Login</a>";
    echo "<a href='signup.php' class='navbtn'>Sign Up</a>";
}
?>
</div>
</div>
