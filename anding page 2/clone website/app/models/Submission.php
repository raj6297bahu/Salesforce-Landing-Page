<?php

namespace App\Models;

use App\Core\Database;

class Submission
{
	public static function create(string $type, array $payload): void
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('INSERT INTO submissions (type, payload, created_at) VALUES (?, ?, NOW())');
		$stmt->execute([$type, json_encode($payload)]);
	}

	public static function all(): array
	{
		$pdo = Database::connection();
		return $pdo->query('SELECT id, type, payload, created_at FROM submissions ORDER BY id DESC')->fetchAll();
	}

	public static function find(int $id): ?array
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('SELECT id, type, payload, created_at FROM submissions WHERE id = ?');
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}
}
