<h1>Settings</h1>
<form method="post" action="/admin/settings">
	<?php
		$map = [];
		foreach (($settings ?? []) as $row) { $map[$row['key']] = $row['value']; }
	?>
	<label>Header Phone <input type="text" name="settings[header_phone]" value="<?= htmlspecialchars($map['header_phone'] ?? '') ?>"></label>
	<label>Header Email <input type="email" name="settings[header_email]" value="<?= htmlspecialchars($map['header_email'] ?? '') ?>"></label>
	<label>Footer Address <textarea name="settings[footer_address]"><?= htmlspecialchars($map['footer_address'] ?? '') ?></textarea></label>
	<label>Footer Copyright <input type="text" name="settings[footer_copy]" value="<?= htmlspecialchars($map['footer_copy'] ?? '') ?>"></label>
	<button type="submit">Save</button>
</form>
