<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Service
{
	public static function all(int $limit = 0): array
	{
		$pdo = Database::connection();
		$sql = 'SELECT id, title, summary FROM services ORDER BY id DESC';
		if ($limit > 0) {
			$sql .= ' LIMIT ' . (int)$limit;
		}
		return $pdo->query($sql)->fetchAll();
	}

	public static function find(int $id): ?array
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('SELECT id, title, summary FROM services WHERE id = ?');
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	public static function create(string $title, string $summary): void
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('INSERT INTO services (title, summary, created_at) VALUES (?, ?, NOW())');
		$stmt->execute([$title, $summary]);
	}

	public static function update(int $id, string $title, string $summary): void
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('UPDATE services SET title = ?, summary = ? WHERE id = ?');
		$stmt->execute([$title, $summary, $id]);
	}

	public static function delete(int $id): void
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('DELETE FROM services WHERE id = ?');
		$stmt->execute([$id]);
	}
}
