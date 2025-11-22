<section class="hero">
	<div class="container">
		<h1>Transform Your Business with Expert Professional Services</h1>
		<h2>We deliver excellence through innovative solutions, personalized service, and unwavering commitment to your success</h2>
		<div class="actions">
			<a href="/contact">Get Started Today</a>
			<a class="secondary" href="/services">Explore Services</a>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2>Welcome to Excellence</h2>
		<p class="lead">We are a leading professional services firm with expertise spanning multiple industries. Our team of seasoned professionals brings years of experience and a proven track record of delivering exceptional results.</p>
	</div>
</section>

<section class="section" style="background: var(--light);">
	<div class="container">
		<h2>Our Services</h2>
		<p class="lead">Comprehensive solutions tailored to meet your unique business needs</p>
		<div class="grid">
			<?php if (!empty($services)): ?>
				<?php foreach ($services as $service): ?>
					<article class="card fade-in-up">
						<div class="card-icon">💼</div>
						<h3><?= htmlspecialchars($service['title']) ?></h3>
						<p><?= htmlspecialchars($service['summary']) ?></p>
					</article>
				<?php endforeach; ?>
			<?php else: ?>
				<article class="card fade-in-up">
					<div class="card-icon">📊</div>
					<h3>Auditing & Assurance</h3>
					<p>Comprehensive audit services ensuring financial accuracy and regulatory compliance for your business.</p>
				</article>
				<article class="card fade-in-up">
					<div class="card-icon">💰</div>
					<h3>Tax Advisory</h3>
					<p>Expert tax planning and advisory services to optimize your financial position and ensure compliance.</p>
				</article>
				<article class="card fade-in-up">
					<div class="card-icon">📈</div>
					<h3>Financial Consulting</h3>
					<p>Strategic financial guidance to help you make informed decisions and achieve your business goals.</p>
				</article>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="stats">
			<div class="stat-card fade-in-up">
				<div class="number">500+</div>
				<div class="label">Happy Clients</div>
			</div>
			<div class="stat-card fade-in-up">
				<div class="number">15+</div>
				<div class="label">Years Experience</div>
			</div>
			<div class="stat-card fade-in-up">
				<div class="number">98%</div>
				<div class="label">Success Rate</div>
			</div>
			<div class="stat-card fade-in-up">
				<div class="number">24/7</div>
				<div class="label">Support Available</div>
			</div>
		</div>
	</div>
</section>
