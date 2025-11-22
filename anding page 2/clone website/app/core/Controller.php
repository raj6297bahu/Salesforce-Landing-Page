<?php

namespace App\Core;

class Controller
{
	protected function render(string $view, array $data = []): void
	{
		// Set default title if not provided
		if (!isset($data['title'])) {
			$data['title'] = 'Professional Services';
		}
		extract($data);
		$viewFile = BASE_PATH . '/app/views/' . $view . '.php';
		$layout = BASE_PATH . '/app/views/layouts/main.php';
		ob_start();
		require $viewFile;
		$content = ob_get_clean();
		require $layout;
	}

	protected function redirect(string $path): void
	{
		header('Location: ' . $path);
		exit;
	}
}
