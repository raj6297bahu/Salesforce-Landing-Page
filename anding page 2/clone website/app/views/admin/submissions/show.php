<h1>Submission Detail</h1>
<?php if (!$submission): ?>
	<p>Not found.</p>
<?php else: ?>
	<p><strong>ID:</strong> <?= (int)$submission['id'] ?></p>
	<p><strong>Type:</strong> <?= htmlspecialchars($submission['type']) ?></p>
	<p><strong>Created:</strong> <?= htmlspecialchars($submission['created_at']) ?></p>
	<pre><?= htmlspecialchars($submission['payload']) ?></pre>
<?php endif; ?>

