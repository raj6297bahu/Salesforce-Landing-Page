<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Submission;

class SubmissionController extends Controller
{
	public function submitContact(): void
	{
		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$phone = trim($_POST['phone'] ?? '');
		$message = trim($_POST['message'] ?? '');
		Submission::create('contact', compact('name', 'email', 'phone', 'message'));
		$this->redirect('/contact');
	}

	public function submitCareer(): void
	{
		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$phone = trim($_POST['phone'] ?? '');
		$position = trim($_POST['position'] ?? '');
		Submission::create('career', compact('name', 'email', 'phone', 'position'));
		$this->redirect('/career');
	}

	public function index(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$submissions = Submission::all();
		$this->render('admin/submissions/index', ['submissions' => $submissions]);
	}

	public function show(): void
	{
		if (!Auth::check()) {
			$this->redirect('/admin/login');
		}
		$id = (int)($_GET['id'] ?? 0);
		$submission = Submission::find($id);
		$this->render('admin/submissions/show', ['submission' => $submission]);
	}
}
