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
$q = "SELECT * FROM books WHERE owner_id = $userid ORDER BY added_on DESC";
$r = $p->query($q);
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<h2 class='section-title'>My Books</h2>
<table class='data-table'>
<tr><th>Title</th><th>Author</th><th>Category</th><th>Type</th><th>Format</th><th>Price</th><th>Condition</th><th>Status</th><th>Action</th></tr>
<?php
$count = 0;
while ($row = $r->fetch()) {
    $count++;
    echo "<tr>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['author'] . "</td>";
    echo "<td>" . $row['category'] . "</td>";
    echo "<td>" . $row['booktype'] . "</td>";
    echo "<td>" . $row['bookformat'] . "</td>";
    if ($row['booktype'] == "Sell") echo "<td>Rs. " . $row['price'] . "</td>";
    else echo "<td>Free</td>";
    echo "<td>" . $row['bcondition'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td><a href='bookdetails.php?id=" . $row['id'] . "' class='btn-green'>Manage</a> <a href='deletebook.php?id=" . $row['id'] . "' class='btn-danger' onclick='return confirmDelete()'>Delete</a></td>";
    echo "</tr>";
}
if ($count == 0) echo "<tr><td colspan='9'>You have not added any book yet. <a href='addbook.php'>Add your first book</a></td></tr>";
?>
</table>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
