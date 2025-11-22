<section class="section" style="padding-top: 100px;">
	<div class="container">
		<h1 class="text-center">Join Our Team</h1>
		<p class="lead">We're always looking for talented individuals who share our passion for excellence. Explore career opportunities with us.</p>
		
		<form method="post" action="/career" enctype="multipart/form-data">
			<label>
				Full Name
				<input type="text" name="name" required placeholder="Enter your full name">
			</label>
			
			<label>
				Email Address
				<input type="email" name="email" required placeholder="your.email@example.com">
			</label>
			
			<label>
				Phone Number
				<input type="tel" name="phone" placeholder="+91 12345 67890">
			</label>
			
			<label>
				Position Applied For
				<input type="text" name="position" placeholder="e.g., Senior Consultant, Tax Advisor">
			</label>
			
			<label>
				Resume/CV
				<input type="file" name="resume" accept=".pdf,.doc,.docx">
			</label>
			
			<label>
				Cover Letter / Additional Information
				<textarea name="message" placeholder="Tell us why you'd like to join our team..."></textarea>
			</label>
			
			<button type="submit">Submit Application</button>
		</form>
	</div>
</section>
