<?php

namespace App\Models;

use App\Core\Database;

class User
{
	public static function findByEmail(string $email): ?array
	{
		$pdo = Database::connection();
		$stmt = $pdo->prepare('SELECT id, email, password_hash FROM users WHERE email = ? LIMIT 1');
		$stmt->execute([$email]);
		$row = $stmt->fetch();
		return $row ?: null;
	}
}
