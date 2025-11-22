<?php

namespace App\Core;

class Router
{
	private array $routes = [
		'GET' => [],
		'POST' => [],
	];

	public function get(string $path, callable|array $handler): void
	{
		$this->routes['GET'][$this->normalize($path)] = $handler;
	}

	public function post(string $path, callable|array $handler): void
	{
		$this->routes['POST'][$this->normalize($path)] = $handler;
	}

	public function dispatch(string $method, string $path): void
	{
		$method = strtoupper($method);
		$normalizedPath = $this->normalize($path);
		$handler = $this->routes[$method][$normalizedPath] ?? null;

		if (!$handler) {
			http_response_code(404);
			echo '404 Not Found';
			return;
		}

		if (is_array($handler)) {
			[$class, $action] = $handler;
			$instance = new $class();
			$instance->$action();
			return;
		}

		call_user_func($handler);
	}

	private function normalize(string $path): string
	{
		$path = rtrim($path, '/') ?: '/';
		return $path;
	}
}
