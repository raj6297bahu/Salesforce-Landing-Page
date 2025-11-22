<h1>Submissions</h1>
<table>
	<thead>
		<tr>
			<th>ID</th>
			<th>Type</th>
			<th>Payload</th>
			<th>Created</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
		<?php foreach (($submissions ?? []) as $s): ?>
			<tr>
				<td><?= (int)$s['id'] ?></td>
				<td><?= htmlspecialchars($s['type']) ?></td>
				<td><code><?= htmlspecialchars($s['payload']) ?></code></td>
				<td><?= htmlspecialchars($s['created_at']) ?></td>
				<td><a href="/admin/submissions/view?id=<?= (int)$s['id'] ?>">View</a></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

