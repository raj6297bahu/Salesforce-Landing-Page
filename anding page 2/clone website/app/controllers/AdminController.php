<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;
use App\Models\Setting;

class AdminController extends Controller
{
	public function login(): void
	{
		if (Auth::check()) {
			$this->redirect('/admin');
		}
		$this->render('admin/login');
	}

	public function doLogin(): void
	{
		$email = $_POST['email'] ?? '';
		$password = $_POST['password'] ?? '';
		$user = User::findByEmail($email);
		if ($user && password_verify($password, $user['password_hash'])) {
			Auth::login((int)$user['id']);
			$this->redirect('/admin');
		}
		$this->render('admin/login', ['error' => 'Invalid credentials']);
	}

	public function logout(): void
	{
		Auth::logout();
		$this->redirect('/admin/login');
	}

	public function dashboard(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$this->render('admin/dashboard');
	}

	public function settings(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$settings = Setting::all();
		$this->render('admin/settings', ['settings' => $settings]);
	}

	public function saveSettings(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		foreach (($_POST['settings'] ?? []) as $key => $value) {
			Setting::set($key, $value);
		}
		$this->redirect('/admin/settings');
	}
}
