<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}

$bookid = $reqtype = $msg = "";
if (isset($_POST['bookid'])) $bookid = htmlspecialchars($_POST['bookid']);
if (isset($_POST['reqtype'])) $reqtype = htmlspecialchars($_POST['reqtype']);
if (isset($_POST['msg'])) $msg = htmlspecialchars($_POST['msg']);

$fail = "";
$fail = validate_message($msg);

if ($fail == "") {
    $q = "SELECT owner_id FROM books WHERE id = $bookid";
    $r = $p->query($q);
    $book = $r->fetch();
    $sender = $_SESSION['userid'];
    $receiver = $book['owner_id'];
    $today = date("Y-m-d");
    $q = "INSERT INTO book_requests (book_id, sender_id, receiver_id, reqtype, message, status, reqdate) VALUES ($bookid, $sender, $receiver, '$reqtype', '$msg', 'Pending', '$today')";
    $p->query($q);
}

function validate_message($m) {
    if ($m == "") {
        return "No message was entered\n";
    } elseif (strlen($m) < 5) {
        return "Message must be at least 5 characters\n";
    } else {
        return "";
    }
}
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<div class='message-box'>
<?php
if ($fail == "") {
    echo "<h2>Request Sent</h2>";
    echo "<p>Your $reqtype request has been sent to the book owner.\nYou can track it from My Requests page.</p>";
    echo "<a href='myrequests.php' class='btn'>View My Requests</a>";
} else {
    echo "<h2>Request Failed</h2>";
    echo "<p>Errors: $fail</p>";
    echo "<a href='bookdetails.php?id=$bookid' class='btn'>Click here to try again</a>";
}
?>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
