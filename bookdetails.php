<?php
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

$id = 0;
if (isset($_GET['id'])) $id = htmlspecialchars($_GET['id']);

$q = "SELECT books.*, users.username, users.email FROM books INNER JOIN users ON books.owner_id = users.id WHERE books.id = $id";
$r = $p->query($q);
$row = $r->fetch();

$unlocked = false;
if (isset($_SESSION['user']) && $row) {
    $q = "SELECT id FROM unlocks WHERE book_id = $id AND user_id = " . $_SESSION['userid'];
    $r2 = $p->query($q);
    if ($r2->fetch()) $unlocked = true;
}

$isOwner = false;
if (isset($_SESSION['user']) && $row && $_SESSION['userid'] == $row['owner_id']) $isOwner = true;

$showFull = false;
if ($row && $row['bookformat'] == "Digital") {
    if ($isOwner || $unlocked || $row['locked'] == "No") $showFull = true;
}
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<?php
if (!$row) {
    echo "<div class='empty-msg'>Book not found.</div>";
} else {
    echo "<div class='detail-wrap'>";
    echo "<div class='detail-cover'>";
    if (!empty($row['cover']) && file_exists($row['cover'])) echo "<img class='detail-img' src='" . $row['cover'] . "'>";
    else echo strtoupper(substr($row['title'], 0, 1));
    echo "</div>";
    echo "<div class='detail-info'>";
    echo "<h2>" . $row['title'] . "</h2>";
    echo "<div class='author-line'>by " . $row['author'] . "</div>";
    echo "<div class='book-meta'>";
    echo "<span class='badge'>" . $row['category'] . "</span>";
    echo "<span class='badge badge-" . strtolower($row['booktype']) . "'>" . $row['booktype'] . "</span>";
    echo "<span class='badge'>" . $row['bcondition'] . "</span>";
    echo "<span class='badge badge-digital'>" . $row['bookformat'] . "</span>";
    echo "<span class='badge'>" . $row['status'] . "</span>";
    echo "</div>";
    if ($row['booktype'] == "Sell") echo "<div class='book-price'>Rs. " . $row['price'] . "</div>";
    else echo "<div class='book-price'>Free</div>";
    echo "<p class='desc'>" . $row['description'] . "</p>";
    echo "<div class='detail-rows'>";
    echo "<p><b>Owner</b> " . $row['username'] . "</p>";
    echo "<p><b>Owner Email</b> " . $row['email'] . "</p>";
    echo "<p><b>Added On</b> " . $row['added_on'] . "</p>";
    echo "</div>";

    if ($row['bookformat'] == "Digital" && !empty($row['bookfile']) && file_exists($row['bookfile'])) {
        echo "<div class='pdf-section'>";
        if ($showFull) {
            echo "<h3>Full PDF Viewer</h3>";
            if ($isOwner || $unlocked) echo "<p class='pdf-note'>This book is unlocked for you. You can view and download the full PDF.</p>";
            else echo "<p class='pdf-note'>The owner has made this book free for everyone. You can view and download the full PDF.</p>";
            echo "<a href='" . $row['bookfile'] . "' download class='btn'>Download PDF</a>";
        } else {
            echo "<h3>Preview (First " . $row['preview_pages'] . " Pages)</h3>";
            echo "<p class='pdf-note'>The remaining pages are locked by the owner. Send a request and ask the owner to unlock this book for you.</p>";
        }
        echo "<div id='pdfviewer' data-src='" . $row['bookfile'] . "' data-limit='" . ($showFull ? 0 : $row['preview_pages']) . "'></div>";
        echo "</div>";

        if ($isOwner) {
            echo "<div class='request-card'>";
            echo "<h3>Owner Controls</h3>";
            echo "<table class='form-table'>";
            echo "<tr><td>Lock Remaining Pages</td><td>";
            echo "<form method='post' action='unlock.php?bookid=" . $row['id'] . "&act=lock'>";
            echo "<select name='locked'>";
            if ($row['locked'] == "Yes") echo "<option selected>Yes</option><option>No</option>";
            else echo "<option>Yes</option><option selected>No</option>";
            echo "</select> ";
            echo "<input type='submit' value='Save' class='btn-ghost'>";
            echo "</form>";
            echo "</td></tr>";
            echo "<tr><td>Unlock For User</td><td>";
            echo "<form method='post' action='unlock.php?bookid=" . $row['id'] . "'>";
            echo "<select name='userid'>";
            $q3 = "SELECT id, username FROM users WHERE id != " . $row['owner_id'] . " ORDER BY username";
            $r3 = $p->query($q3);
            while ($u = $r3->fetch()) echo "<option value='" . $u['id'] . "'>" . $u['username'] . "</option>";
            echo "</select> ";
            echo "<input type='submit' value='Unlock' class='btn-green'>";
            echo "</form>";
            echo "</td></tr>";
            echo "</table>";
            echo "</div>";
        }
    }

    if (isset($_SESSION['user']) && $_SESSION['userid'] != $row['owner_id'] && $row['status'] == "Available") {
        echo "<div class='request-card'>";
        echo "<h3>Send a Request to the Owner</h3>";
        echo "<table class='form-table'>";
        echo "<form method='post' action='sendrequest.php' onsubmit='return validateRequest(this)'>";
        echo "<input type='hidden' name='bookid' value='" . $row['id'] . "'>";
        echo "<tr><td>Request Type</td><td><select name='reqtype'>";
        if ($row['booktype'] == "Sell") echo "<option>Buy</option>";
        if ($row['booktype'] == "Lend") echo "<option>Lend</option>";
        if ($row['booktype'] == "Exchange") echo "<option>Exchange</option>";
        echo "</select></td></tr>";
        echo "<tr><td>Message</td><td><textarea name='msg'></textarea></td></tr>";
        echo "<tr class='submit-row'><td colspan='2'><input type='submit' value='Send Request'></td></tr>";
        echo "</form></table>";
        echo "</div>";
    } elseif (isset($_SESSION['user']) && $_SESSION['userid'] == $row['owner_id']) {
        echo "<p class='desc'>This is your own book. You can manage it from <a href='mybooks.php'>My Books</a>.</p>";
    } else {
        echo "<a href='signin.php' class='btn'>Login to send a request</a>";
    }
    echo "</div>";
    echo "</div>";
}
?>
</div>
<script type='text/javascript' src='viewer.js'></script>
<script type='text/javascript' src='https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js'></script>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
