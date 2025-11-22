<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
	public function index(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$services = Service::all();
		$this->render('admin/services/index', ['services' => $services]);
	}

	public function create(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$this->render('admin/services/create');
	}

	public function store(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$title = $_POST['title'] ?? '';
		$summary = $_POST['summary'] ?? '';
		Service::create($title, $summary);
		$this->redirect('/admin/services');
	}

	public function edit(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$id = (int)($_GET['id'] ?? 0);
		$service = Service::find($id);
		$this->render('admin/services/edit', ['service' => $service]);
	}

	public function update(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$id = (int)($_POST['id'] ?? 0);
		$title = $_POST['title'] ?? '';
		$summary = $_POST['summary'] ?? '';
		Service::update($id, $title, $summary);
		$this->redirect('/admin/services');
	}

	public function destroy(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$id = (int)($_POST['id'] ?? 0);
		Service::delete($id);
		$this->redirect('/admin/services');
	}
}
