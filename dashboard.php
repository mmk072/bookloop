<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}

$userid = $_SESSION['userid'];

$q = "SELECT COUNT(*) AS total FROM books WHERE owner_id = $userid";
$r = $p->query($q);
$mybooks = $r->fetch();

$q = "SELECT COUNT(*) AS total FROM book_requests WHERE receiver_id = $userid AND status = 'Pending'";
$r = $p->query($q);
$received = $r->fetch();

$q = "SELECT COUNT(*) AS total FROM book_requests WHERE sender_id = $userid";
$r = $p->query($q);
$sent = $r->fetch();

$q = "SELECT COUNT(*) AS total FROM books WHERE status = 'Available'";
$r = $p->query($q);
$available = $r->fetch();
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<div class='hero'>
<h1>Welcome, <span><?php echo $_SESSION['user']; ?></span></h1>
<p>Your BookLoop dashboard. Manage your books, track requests and find new books to read.</p>
</div>
<div class='stats-grid'>
<div class='stat-card'><div class='stat-num'><?php echo $mybooks['total']; ?></div><div class='stat-label'>My Books</div></div>
<div class='stat-card'><div class='stat-num'><?php echo $received['total']; ?></div><div class='stat-label'>Pending Requests</div></div>
<div class='stat-card'><div class='stat-num'><?php echo $sent['total']; ?></div><div class='stat-label'>Requests Sent</div></div>
<div class='stat-card'><div class='stat-num'><?php echo $available['total']; ?></div><div class='stat-label'>Books Available</div></div>
</div>
<div class='quick-actions'>
<a href='addbook.php' class='btn'>Add a Book</a>
<a href='index.php' class='btn-ghost'>Browse Books</a>
<a href='mybooks.php' class='btn-ghost'>My Books</a>
<a href='myrequests.php' class='btn-ghost'>My Requests</a>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
