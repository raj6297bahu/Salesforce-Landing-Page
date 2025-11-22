<h1>Admin Login</h1>
<?php if (!empty($error)): ?>
	<p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post" action="/admin/login">
	<label>Email <input type="email" name="email" required></label>
	<label>Password <input type="password" name="password" required></label>
	<button type="submit">Login</button>
</form>
