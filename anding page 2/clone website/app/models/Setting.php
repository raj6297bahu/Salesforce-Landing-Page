<?php

namespace App\Models;

use App\Core\Database;

class Setting
{
	public static function all(): array
	{
		$pdo = Database::connection();
		return $pdo->query('SELECT `key`, `value` FROM settings')->fetchAll();
	}

	public static function get(string $key, string $default = ''): string
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('SELECT `value` FROM settings WHERE `key` = ? LIMIT 1');
		$stmt->execute([$key]);
		$row = $stmt->fetch();
		return $row['value'] ?? $default;
	}

	public static function set(string $key, string $value): void
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
		$stmt->execute([$key, $value]);
	}
}
