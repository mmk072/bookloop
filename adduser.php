<?php
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

$fn = $sn = $un = $pw = $age = $em = "";
if (isset($_POST['fn'])) $fn = htmlspecialchars($_POST['fn']);
if (isset($_POST['sn'])) $sn = htmlspecialchars($_POST['sn']);
if (isset($_POST['un'])) $un = htmlspecialchars($_POST['un']);
if (isset($_POST['pw'])) $pw = $_POST['pw'];
if (isset($_POST['age'])) $age = htmlspecialchars($_POST['age']);
if (isset($_POST['em'])) $em = htmlspecialchars($_POST['em']);

$fail = "";
$fail = validate_forename($fn);
$fail .= validate_surname($sn);
$fail .= validate_username($un);
$fail .= validate_password($pw);
$fail .= validate_age($age);
$fail .= validate_email($em);

if ($fail == "") {
    $q = "SELECT id FROM users WHERE username = '$un' OR email = '$em'";
    $r = $p->query($q);
    $row = $r->fetch();
    if ($row) {
        $fail = "Username or email already exists\n";
    } else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $q = "INSERT INTO users (forename, surname, username, password, age, email) VALUES ('$fn', '$sn', '$un', '$hash', '$age', '$em')";
        $p->query($q);
    }
}

function validate_forename($fn) {
    return ($fn == "") ? "Enter forename\n" : "";
}

function validate_surname($sn) {
    return ($sn == "") ? "Enter surname\n" : "";
}

function validate_username($u) {
    if ($u == "") {
        return "No user name was entered\n";
    } elseif (strlen($u) < 5) {
        return "Username must be at least 5 characters\n";
    } elseif (preg_match("/[^a-zA-Z0-9_-]/", $u)) {
        return "Username should only contain a-z A-Z 0-9 _ and -\n";
    } else {
        return "";
    }
}

function validate_password($pw) {
    if ($pw == "") {
        return "No password was entered\n";
    } elseif (strlen($pw) < 6) {
        return "Password must be at least 6 characters long\n";
    } elseif (!preg_match("/[a-z]/", $pw) || !preg_match("/[A-Z]/", $pw) || !preg_match("/[0-9]/", $pw)) {
        return "Password must contain one of a-z, A-Z, 0-9\n";
    } else {
        return "";
    }
}

function validate_age($age) {
    if ($age == "") {
        return "Age must not be empty\n";
    } elseif (!is_numeric($age)) {
        return "Age must be a number\n";
    } elseif ($age < 18 || $age > 110) {
        return "Age must be between 18 and 110\n";
    } else {
        return "";
    }
}

function validate_email($em) {
    if ($em == "") {
        return "No email was entered\n";
    } elseif (!preg_match("/^[a-zA-Z0-9.@_-]+$/", $em)) {
        return "Email address is invalid\n";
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
    echo "<h2>Signup Successful</h2>";
    echo "<p>User $un data added successfully.\nNow you can login to BookLoop.</p>";
    echo "<a href='signin.php' class='btn'>Login Now</a>";
} else {
    echo "<h2>Signup Failed</h2>";
    echo "<p>Errors: $fail</p>";
    echo "<a href='signup.php' class='btn'>Click here to fill data again</a>";
}
?>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
