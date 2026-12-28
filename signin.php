<?php require_once 'header.php'; ?>
<div class='container'>
<div class='form-card'>
<h2>Welcome <span>Back</span></h2>
<p class='form-sub'>Login to continue with BookLoop</p>
<table class='form-table'>
<th colspan='2' align='center'>Login Form</th>
<form method='post' action='checklogin.php' onsubmit='return validateSignin(this)'>
<tr><td>Username</td><td><input type='text' name='un'></td></tr>
<tr><td>Password</td><td><input type='password' name='pw'></td></tr>
<tr class='submit-row'><td colspan='2'><input type='submit' value='Login'></td></tr>
</form>
</table>
<p class='form-link'>New to BookLoop? <a href='signup.php'>Create an account</a></p>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
