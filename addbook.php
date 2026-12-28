<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}
require_once 'header.php';
?>
<div class='container'>
<div class='form-card'>
<h2>Add a <span>Book</span></h2>
<p class='form-sub'>Share a book with other students on BookLoop</p>
<table class='form-table'>
<th colspan='2' align='center'>Add Book Form</th>
<form method='post' action='savebook.php' enctype='multipart/form-data' onsubmit='return validateBook(this)'>
<tr><td>Title</td><td><input type='text' name='title'></td></tr>
<tr><td>Author</td><td><input type='text' name='author'></td></tr>
<tr><td>Category</td><td><select name='category'>
<option>Computer Science</option>
<option>Mathematics</option>
<option>Physics</option>
<option>Chemistry</option>
<option>Biology</option>
<option>English</option>
<option>Urdu</option>
<option>Other</option>
</select></td></tr>
<tr><td>Format</td><td><select name='bookformat' id='bookformat' onchange='toggleFormat()'>
<option>Physical</option>
<option>Digital</option>
</select></td></tr>
<tr><td>Type</td><td><select name='btype' id='btype' onchange='togglePrice()'>
<option>Sell</option>
<option>Lend</option>
<option>Exchange</option>
</select></td></tr>
<tr><td>Price (Rs.)</td><td><input type='text' name='price' id='price' onkeyup='checkPriceType()'><br><span id='pricemsg'></span></td></tr>
<tr><td>Cover Image</td><td><input type='file' name='cover' id='cover' accept='image/*' onchange='previewCover()'><br><img id='coverpreview' class='coverpreview' alt='cover preview'></td></tr>
<tr class='digital-only'><td>PDF File</td><td><input type='file' name='bookfile' id='bookfile' accept='.pdf'></td></tr>
<tr class='digital-only'><td>Preview Pages</td><td><input type='text' name='previewpages' id='previewpages' value='4'></td></tr>
<tr class='digital-only'><td>Lock Remaining Pages</td><td><select name='locked'>
<option>Yes</option>
<option>No</option>
</select></td></tr>
<tr><td>Condition</td><td><select name='condition'>
<option>New</option>
<option>Like New</option>
<option>Good</option>
<option>Fair</option>
</select></td></tr>
<tr><td>Description</td><td><textarea name='desc'></textarea></td></tr>
<tr class='submit-row'><td colspan='2'><input type='submit' value='Add Book'></td></tr>
</form>
</table>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
