<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}

$bookid = 0;
if (isset($_GET['bookid'])) $bookid = htmlspecialchars($_GET['bookid']);
$act = "";
if (isset($_GET['act'])) $act = htmlspecialchars($_GET['act']);

$q = "SELECT * FROM books WHERE id = $bookid AND owner_id = " . $_SESSION['userid'];
$r = $p->query($q);
$book = $r->fetch();

if ($book) {
    if ($act == "lock") {
        $locked = "";
        if (isset($_POST['locked'])) $locked = htmlspecialchars($_POST['locked']);
        if ($locked == "Yes" || $locked == "No") {
            $q = "UPDATE books SET locked = '$locked' WHERE id = $bookid";
            $p->query($q);
        }
    } else {
        $userid = 0;
        if (isset($_POST['userid'])) $userid = (int)$_POST['userid'];
        if ($userid > 0) {
            $q = "INSERT IGNORE INTO unlocks (book_id, user_id) VALUES ($bookid, $userid)";
            $p->query($q);
        }
    }
}

header("Location: bookdetails.php?id=$bookid");
exit;
?>
