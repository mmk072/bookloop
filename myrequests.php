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

$q = "SELECT book_requests.*, books.title, users.username AS sender FROM book_requests INNER JOIN books ON book_requests.book_id = books.id INNER JOIN users ON book_requests.sender_id = users.id WHERE book_requests.receiver_id = $userid ORDER BY book_requests.reqdate DESC";
$received = $p->query($q);

$q = "SELECT book_requests.*, books.title, users.username AS receiver FROM book_requests INNER JOIN books ON book_requests.book_id = books.id INNER JOIN users ON book_requests.receiver_id = users.id WHERE book_requests.sender_id = $userid ORDER BY book_requests.reqdate DESC";
$sent = $p->query($q);
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<h2 class='section-title'>Requests Received</h2>
<table class='data-table'>
<tr><th>Book</th><th>From</th><th>Type</th><th>Message</th><th>Status</th><th>Action</th></tr>
<?php
$count = 0;
while ($row = $received->fetch()) {
    $count++;
    echo "<tr>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['sender'] . "</td>";
    echo "<td>" . $row['reqtype'] . "</td>";
    echo "<td>" . $row['message'] . "</td>";
    echo "<td class='status-" . strtolower($row['status']) . "'>" . $row['status'] . "</td>";
    if ($row['status'] == "Pending") {
        echo "<td><a href='updaterequest.php?id=" . $row['id'] . "&status=Accepted' class='btn-green'>Accept</a> <a href='updaterequest.php?id=" . $row['id'] . "&status=Declined' class='btn-danger'>Decline</a></td>";
    } else {
        echo "<td>-</td>";
    }
    echo "</tr>";
}
if ($count == 0) echo "<tr><td colspan='6'>No requests received yet.</td></tr>";
?>
</table>
<h2 class='section-title'>Requests Sent</h2>
<table class='data-table'>
<tr><th>Book</th><th>To</th><th>Type</th><th>Message</th><th>Status</th></tr>
<?php
$count = 0;
while ($row = $sent->fetch()) {
    $count++;
    echo "<tr>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['receiver'] . "</td>";
    echo "<td>" . $row['reqtype'] . "</td>";
    echo "<td>" . $row['message'] . "</td>";
    echo "<td class='status-" . strtolower($row['status']) . "'>" . $row['status'] . "</td>";
    echo "</tr>";
}
if ($count == 0) echo "<tr><td colspan='5'>No requests sent yet. Browse books and send a request.</td></tr>";
?>
</table>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
