<?php
require_once 'login.php';
try { $p = new PDO($attr, $user, $pass, $opts); }
catch(PDOException $e) { echo $e->getMessage(); }

$search = "";
$category = "";
$booktype = "";
if (isset($_GET['search'])) $search = htmlspecialchars($_GET['search']);
if (isset($_GET['category'])) $category = htmlspecialchars($_GET['category']);
if (isset($_GET['booktype'])) $booktype = htmlspecialchars($_GET['booktype']);

$q = "SELECT books.*, users.username FROM books INNER JOIN users ON books.owner_id = users.id WHERE books.status = 'Available'";
if ($search != "") $q .= " AND (books.title LIKE '%$search%' OR books.author LIKE '%$search%')";
if ($category != "") $q .= " AND books.category = '$category'";
if ($booktype != "") $q .= " AND books.booktype = '$booktype'";
$q .= " ORDER BY books.added_on DESC";
$r = $p->query($q);
?>
<?php require_once 'header.php'; ?>
<div class='container'>
<div class='hero'>
<h1>Buy, Sell, Lend & Exchange <span>Books</span></h1>
<p>BookLoop helps students find affordable books and reuse books they no longer need. Search for a book, view its details and send a request to the owner.</p>
<form method='get' action='index.php'>
<div class='searchbox'>
<input type='text' id='search' name='search' placeholder='Search by title or author...' value='<?php echo $search; ?>' onkeyup='liveSearch()'>
<select name='category'>
<option value=''>All Categories</option>
<option <?php if ($category == "Computer Science") echo "selected"; ?>>Computer Science</option>
<option <?php if ($category == "Mathematics") echo "selected"; ?>>Mathematics</option>
<option <?php if ($category == "Physics") echo "selected"; ?>>Physics</option>
<option <?php if ($category == "Chemistry") echo "selected"; ?>>Chemistry</option>
<option <?php if ($category == "Biology") echo "selected"; ?>>Biology</option>
<option <?php if ($category == "English") echo "selected"; ?>>English</option>
<option <?php if ($category == "Urdu") echo "selected"; ?>>Urdu</option>
<option <?php if ($category == "Other") echo "selected"; ?>>Other</option>
</select>
<select name='booktype'>
<option value=''>All Types</option>
<option <?php if ($booktype == "Sell") echo "selected"; ?>>Sell</option>
<option <?php if ($booktype == "Lend") echo "selected"; ?>>Lend</option>
<option <?php if ($booktype == "Exchange") echo "selected"; ?>>Exchange</option>
</select>
<input type='submit' class='btn' value='Search'>
</div>
</form>
</div>
<h2 class='section-title'>Available Books</h2>
<div class='book-grid'>
<?php
$count = 0;
while ($row = $r->fetch()) {
    $count++;
    echo "<div class='book-card'>";
    echo "<div class='book-cover'>";
    if (!empty($row['cover']) && file_exists($row['cover'])) echo "<img class='card-img' src='" . $row['cover'] . "'>";
    else echo strtoupper(substr($row['title'], 0, 1));
    echo "</div>";
    echo "<div class='book-title'>" . $row['title'] . "</div>";
    echo "<div class='book-author'>by " . $row['author'] . "</div>";
    echo "<div class='book-meta'>";
    echo "<span class='badge'>" . $row['category'] . "</span>";
    echo "<span class='badge badge-" . strtolower($row['booktype']) . "'>" . $row['booktype'] . "</span>";
    if ($row['bookformat'] == "Digital") echo "<span class='badge badge-digital'>Digital</span>";
    echo "<span class='badge'>" . $row['bcondition'] . "</span>";
    echo "</div>";
    if ($row['booktype'] == "Sell") echo "<div class='book-price'>Rs. " . $row['price'] . "</div>";
    else echo "<div class='book-price'>Free</div>";
    echo "<div class='book-owner'>Owner: " . $row['username'] . "</div>";
    echo "<a href='bookdetails.php?id=" . $row['id'] . "' class='btn-ghost'>View Details</a>";
    echo "</div>";
}
if ($count == 0) echo "<div class='empty-msg'>No books found. Try a different search or add a new book.</div>";
?>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
