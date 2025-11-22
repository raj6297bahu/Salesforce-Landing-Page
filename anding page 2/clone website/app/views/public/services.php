<section class="section" style="padding-top: 100px;">
	<div class="container">
		<h1>Our Services</h1>
		<p class="lead">We offer a comprehensive range of professional services designed to meet all your business needs</p>
		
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
					<p>Comprehensive audit services ensuring financial accuracy, regulatory compliance, and providing valuable insights for your business growth and risk management.</p>
				</article>
				
				<article class="card fade-in-up">
					<div class="card-icon">💰</div>
					<h3>Direct Tax Advisory</h3>
					<p>Expert tax planning and advisory services to optimize your tax position, ensure compliance, and maximize your financial returns through strategic tax management.</p>
				</article>
				
				<article class="card fade-in-up">
					<div class="card-icon">🧾</div>
					<h3>GST Advisory</h3>
					<p>Complete GST compliance, filing, and advisory services to help you navigate the complexities of GST regulations and optimize your tax efficiency.</p>
				</article>
				
				<article class="card fade-in-up">
					<div class="card-icon">⚖️</div>
					<h3>Company Law Compliance</h3>
					<p>Full spectrum of corporate law services including company formation, secretarial services, compliance management, and regulatory filings.</p>
				</article>
				
				<article class="card fade-in-up">
					<div class="card-icon">📈</div>
					<h3>Financial Consulting</h3>
					<p>Strategic financial guidance, business valuation, mergers & acquisitions support, and investment advisory to drive your business forward.</p>
				</article>
				
				<article class="card fade-in-up">
					<div class="card-icon">📋</div>
					<h3>Management Consultancy</h3>
					<p>Business process optimization, strategic planning, operational excellence, and transformation consulting to enhance your competitive advantage.</p>
				</article>
			<?php endif; ?>
		</div>
	</div>
</section>
