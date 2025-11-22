<?php

namespace App\Core;

class Auth
{
	public static function check(): bool
	{
		return isset($_SESSION['admin_id']);
	}

	public static function login(int $userId): void
	{
		$_SESSION['admin_id'] = $userId;
	}

	public static function logout(): void
	{
		unset($_SESSION['admin_id']);
		session_destroy();
	}
}
