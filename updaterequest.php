<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
}

$id = 0;
$status = "";
if (isset($_GET['id'])) $id = htmlspecialchars($_GET['id']);
if (isset($_GET['status'])) $status = htmlspecialchars($_GET['status']);

$userid = $_SESSION['userid'];
$q = "SELECT * FROM book_requests WHERE id = $id AND receiver_id = $userid";
$r = $p->query($q);
$req = $r->fetch();

if ($req && ($status == "Accepted" || $status == "Declined")) {
    $q = "UPDATE book_requests SET status = '$status' WHERE id = $id";
    $p->query($q);
    if ($status == "Accepted" && $req['reqtype'] == "Buy") {
        $bookid = $req['book_id'];
        $q = "UPDATE books SET status = 'Sold' WHERE id = $bookid";
        $p->query($q);
    }
}

header("Location: myrequests.php");
exit;
?>
