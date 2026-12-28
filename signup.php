<?php require_once 'header.php'; ?>
<div class='container'>
<div class='form-card'>
<h2>Create Your <span>Account</span></h2>
<p class='form-sub'>Join BookLoop to buy, sell, lend and exchange books</p>
<table class='form-table'>
<th colspan='2' align='center'>Signup Form</th>
<form method='post' action='adduser.php' onsubmit='return validateSignup(this)'>
<tr><td>Forename</td><td><input type='text' name='fn'></td></tr>
<tr><td>Surname</td><td><input type='text' name='sn'></td></tr>
<tr><td>Username</td><td><input type='text' name='un'></td></tr>
<tr><td>Password</td><td><input type='password' name='pw'></td></tr>
<tr><td>Age</td><td><input type='text' name='age'></td></tr>
<tr><td>Email</td><td><input type='text' name='em'></td></tr>
<tr class='submit-row'><td colspan='2'><input type='submit' value='Signup'></td></tr>
</form>
</table>
<p class='form-link'>Already have an account? <a href='signin.php'>Login here</a></p>
</div>
</div>
<div class='footer'>BookLoop - Made for students who love books | <span>Buy</span> . <span>Sell</span> . <span>Lend</span> . <span>Exchange</span></div>
</body>
</html>
