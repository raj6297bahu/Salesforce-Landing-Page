<h1>Edit Service</h1>
<?php if (!$service): ?>
	<p>Service not found.</p>
<?php else: ?>
<form method="post" action="/admin/services/update">
	<input type="hidden" name="id" value="<?= (int)$service['id'] ?>">
	<label>Title <input type="text" name="title" value="<?= htmlspecialchars($service['title']) ?>" required></label>
	<label>Summary <textarea name="summary" required><?= htmlspecialchars($service['summary']) ?></textarea></label>
	<button type="submit">Save</button>
</form>
<?php endif; ?>

