<h1>Services</h1>
<a href="/admin/services/create">Add Service</a>
<table>
	<thead>
		<tr>
			<th>ID</th>
			<th>Title</th>
			<th>Summary</th>
			<th>Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach (($services ?? []) as $s): ?>
			<tr>
				<td><?= (int)$s['id'] ?></td>
				<td><?= htmlspecialchars($s['title']) ?></td>
				<td><?= htmlspecialchars($s['summary']) ?></td>
				<td>
					<a href="/admin/services/edit?id=<?= (int)$s['id'] ?>">Edit</a>
					<form method="post" action="/admin/services/delete" style="display:inline">
						<input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
						<button type="submit">Delete</button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
