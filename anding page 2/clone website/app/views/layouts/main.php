<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Professional services firm providing expert guidance in auditing, taxation, company law, and consultancy">
	<title><?= htmlspecialchars($title ?? 'Professional Services') ?> | SGPA & Associates</title>
	<link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
	<header>
		<div class="topbar">
			<div class="container">
				<div>📞 Phone: <?= htmlspecialchars(App\Models\Setting::get('header_phone', '+91 78478 37543')) ?></div>
				<div>✉️ Email: <a href="mailto:<?= htmlspecialchars(App\Models\Setting::get('header_email', 'consultsgpa@gmail.com')) ?>"><?=
					htmlspecialchars(App\Models\Setting::get('header_email', 'consultsgpa@gmail.com'))
				?></a></div>
			</div>
		</div>
		<div class="navbar container">
			<div class="brand">S G P A & Associates</div>
			<nav>
				<a href="/">Home</a>
				<a href="/about">About</a>
				<a href="/services">Services</a>
				<a href="/gallery">Gallery</a>
				<a href="/contact">Contact</a>
				<a href="/career">Career</a>
			</nav>
		</div>
	</header>
	<main>
		<?= $content ?>
	</main>
	<footer>
		<div class="container cols">
			<div>
				<h3>About Us</h3>
				<p>Professionally managed firm specializing in Auditing, Taxation, Company Law & Consultancy services with a commitment to excellence.</p>
			</div>
			<div>
				<h3>Quick Links</h3>
				<ul>
					<li><a href="/">Home</a></li>
					<li><a href="/about">About Us</a></li>
					<li><a href="/services">Our Services</a></li>
					<li><a href="/contact">Contact Us</a></li>
					<li><a href="/career">Careers</a></li>
				</ul>
			</div>
			<div>
				<h3>Get In Touch</h3>
				<p style="margin-bottom: 12px;">📍 <?= nl2br(htmlspecialchars(App\Models\Setting::get('footer_address', 'Jyangra, Ghosh Para, Baguihati, Rajarhat Road, Kolkata-700059'))) ?></p>
				<p style="margin-bottom: 12px;">📞 <?= htmlspecialchars(App\Models\Setting::get('header_phone', '+91 78478 37543')) ?></p>
				<p>✉️ <a href="mailto:<?= htmlspecialchars(App\Models\Setting::get('header_email', 'consultsgpa@gmail.com')) ?>"><?=
					htmlspecialchars(App\Models\Setting::get('header_email', 'consultsgpa@gmail.com'))
				?></a></p>
			</div>
		</div>
		<div class="copyright">
			&copy; <?= date('Y') ?> <?= htmlspecialchars(App\Models\Setting::get('footer_copy', 'SGPA & Associates. All rights reserved.')) ?>
		</div>
	</footer>
</body>
</html>
