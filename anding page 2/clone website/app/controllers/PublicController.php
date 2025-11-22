<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;

class PublicController extends Controller
{
	public function home(): void
	{
		$services = Service::all(limit: 6);
		$this->render('public/home', ['services' => $services, 'title' => 'Home']);
	}

	public function about(): void
	{
		$this->render('public/about', ['title' => 'About Us']);
	}

	public function services(): void
	{
		$services = Service::all();
		$this->render('public/services', ['services' => $services, 'title' => 'Our Services']);
	}

	public function gallery(): void
	{
		$this->render('public/gallery', ['title' => 'Gallery']);
	}

	public function contact(): void
	{
		$this->render('public/contact', ['title' => 'Contact Us']);
	}

	public function career(): void
	{
		$this->render('public/career', ['title' => 'Career']);
	}
}
