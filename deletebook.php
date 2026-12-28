<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
}

$id = 0;
if (isset($_GET['id'])) $id = htmlspecialchars($_GET['id']);

$userid = $_SESSION['userid'];
$q = "SELECT cover, bookfile FROM books WHERE id = $id AND owner_id = $userid";
$r = $p->query($q);
$book = $r->fetch();

$q = "DELETE FROM books WHERE id = $id AND owner_id = $userid";
$p->query($q);

if ($book) {
    if (!empty($book['cover']) && file_exists($book['cover'])) unlink($book['cover']);
    if (!empty($book['bookfile']) && file_exists($book['bookfile'])) unlink($book['bookfile']);
}

header("Location: mybooks.php");
exit;
?>
