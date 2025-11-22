<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
	private static ?PDO $pdo = null;

	public static function connection(): PDO
	{
		if (self::$pdo === null) {
			$config = require dirname(__DIR__) . '/config/config.php';
			$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['db']['host'], $config['db']['port'], $config['db']['name']);
			try {
				self::$pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				]);
			} catch (PDOException $e) {
				http_response_code(500);
				echo 'Database connection failed';
				exit;
			}
		}
		return self::$pdo;
	}
}
