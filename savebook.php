<?php
session_start();
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}

$title = $author = $category = $price = $btype = $condition = $desc = "";
$format = "Physical";
$previewpages = "4";
$locked = "Yes";
$cover = "";
$bookfile = "";
if (isset($_POST['title'])) $title = htmlspecialchars($_POST['title']);
if (isset($_POST['author'])) $author = htmlspecialchars($_POST['author']);
if (isset($_POST['category'])) $category = htmlspecialchars($_POST['category']);
if (isset($_POST['price'])) $price = htmlspecialchars($_POST['price']);
if (isset($_POST['btype'])) $btype = htmlspecialchars($_POST['btype']);
if (isset($_POST['condition'])) $condition = htmlspecialchars($_POST['condition']);
if (isset($_POST['desc'])) $desc = htmlspecialchars($_POST['desc']);
if (isset($_POST['bookformat'])) $format = htmlspecialchars($_POST['bookformat']);
if (isset($_POST['previewpages'])) $previewpages = htmlspecialchars($_POST['previewpages']);
if (isset($_POST['locked'])) $locked = htmlspecialchars($_POST['locked']);

$fail = "";
$fail = validate_title($title);
$fail .= validate_author($author);
$fail .= validate_price($price, $btype);
$fail .= validate_description($desc);
$fail .= validate_previewpages($previewpages);

$coverok = true;
$pdfok = true;
if (isset($_FILES['cover']['name']) && $_FILES['cover']['name'] != "") {
    $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
    if (!($ext == "jpg" || $ext == "jpeg" || $ext == "png" || $ext == "gif")) {
        $fail .= "Cover must be a jpg, png or gif image\n";
        $coverok = false;
    }
}
if ($format == "Digital") {
    if (!(isset($_FILES['bookfile']['name']) && $_FILES['bookfile']['name'] != "")) {
        $fail .= "PDF file is required for a digital book\n";
        $pdfok = false;
    } else {
        $ext = strtolower(pathinfo($_FILES['bookfile']['name'], PATHINFO_EXTENSION));
        if ($ext != "pdf") {
            $fail .= "Book file must be a PDF\n";
            $pdfok = false;
        }
    }
}

if ($fail == "") {
    if (!is_dir("uploads/covers")) mkdir("uploads/covers", 0777, true);
    if (!is_dir("uploads/pdfs")) mkdir("uploads/pdfs", 0777, true);
    if ($coverok && isset($_FILES['cover']['name']) && $_FILES['cover']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $fname = "cover_" . time() . "." . $ext;
        move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/covers/" . $fname);
        $cover = "uploads/covers/" . $fname;
    }
    if ($pdfok && isset($_FILES['bookfile']['name']) && $_FILES['bookfile']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['bookfile']['name'], PATHINFO_EXTENSION));
        $fname = "pdf_" . time() . "." . $ext;
        move_uploaded_file($_FILES['bookfile']['tmp_name'], "uploads/pdfs/" . $fname);
        $bookfile = "uploads/pdfs/" . $fname;
    }
}

if ($fail == "") {
    if ($btype != "Sell") $price = 0;
    $owner = $_SESSION['userid'];
    $today = date("Y-m-d");
    $q = "INSERT INTO books (title, author, category, price, booktype, bookformat, bcondition, description, cover, bookfile, preview_pages, locked, owner_id, status, added_on) VALUES ('$title', '$author', '$category', '$price', '$btype', '$format', '$condition', '$desc', '$cover', '$bookfile', $previewpages, '$locked', $owner, 'Available', '$today')";
    $p->query($q);
}

function validate_title($t) {
    if ($t == "") {
        return "No book title was entered\n";
    } elseif (strlen($t) < 3) {
        return "Book title must be at least 3 characters\n";
    } else {
        return "";
    }
}

function validate_author($a) {
    if ($a == "") {
        return "No author name was entered\n";
    } elseif (!preg_match("/[a-zA-Z]/", $a)) {
        return "Author name must contain letters\n";
    } else {
        return "";
    }
}

function validate_price($price, $btype) {
    if ($btype == "Sell") {
        if ($price == "") {
            return "Price must not be empty for selling\n";
        } elseif (!is_numeric($price)) {
            return "Price must be a number\n";
        } elseif ($price <= 0) {
            return "Price must be greater than 0\n";
        }
    }
    return "";
}

function validate_description($d) {
    if ($d == "") {
        return "No description was entered\n";
    } elseif (strlen($d) < 10) {
        return "Description must be at least 10 characters\n";
    } else {
        return "";
    }
}

function validate_previewpages($n) {
    if ($n == "") {
        return "Preview pages must not be empty\n";
    } elseif (!is_numeric($n)) {
        return "Preview pages must be a number\n";
    } elseif ($n < 1 || $n > 20) {
        return "Preview pages must be between 1 and 20\n";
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
    echo "<h2>Book Added</h2>";
    echo "<p>Your book '$title' has been added successfully and is now visible to other students.</p>";
    echo "<a href='mybooks.php' class='btn'>View My Books</a>";
} else {
    echo "<h2>Could Not Add Book</h2>";
    echo "<p>Errors: $fail</p>";
    echo "<a href='addbook.php' class='btn'>Click here to fill data again</a>";
}
?>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
