<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

$un = $pw = "";
if (isset($_POST['un'])) $un = htmlspecialchars($_POST['un']);
if (isset($_POST['pw'])) $pw = $_POST['pw'];

$q = "SELECT * FROM users WHERE username = '$un'";
$r = $p->query($q);
$row = $r->fetch();

if ($row && password_verify($pw, $row['password'])) {
    $_SESSION['user'] = $un;
    $_SESSION['userid'] = $row['id'];
    header("Location: dashboard.php");
    exit;
} else {
    $fail = "Invalid username or password\n";
}
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<div class='message-box'>
<h2>Login Failed</h2>
<p>Errors: <?php echo $fail; ?></p>
<a href='signin.php' class='btn'>Click here to try again</a>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
