<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Task Management System - <?php echo $title; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<link href="<?php echo base_url('assets/css/login.css'); ?>" rel="stylesheet">
</head>
<body>
<div class="login-container">
	<div class="login-card">
		<div class="login-header">
			<h4 class="mb-2">Task Management System</h4>
			<p class="mb-0">Sign in to your account</p>
		</div>
		<div class="login-body">
			<?php if($this->session->flashdata('error')): ?>
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<?php echo $this->session->flashdata('error'); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>
			<?php if($this->session->flashdata('success')): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<?php echo $this->session->flashdata('success'); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>
			<?php if(validation_errors()): ?>
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<?php echo validation_errors(); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>

			<div class="card border-dark mb-3" style="">
				<div class="card-header">Login Credentials</div>
				<div class="card-body">
					<p class="card-text">Email: <b>admin@tms.com</b></p>
					<p class="card-text">Password: <b>abc123</b></p>
					<hr>
					<p class="card-text">Email: <b>user@tms.com</b></p>
					<p class="card-text">Password: <b>abc123</b></p>
				</div>
			</div>

			<form action="<?php echo base_url('auth/process_login'); ?>" method="post" id="loginForm">

			<div class="form-floating">
				<div class="input-group">
					<span class="input-group-text">
						<i class="fas fa-envelope"></i>
					</span>
					<input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="<?php echo set_value('email'); ?>" required>
				</div>
				<div class="invalid-feedback">Please enter a valid email address.</div>
			</div>

			<div class="form-floating">
				<div class="input-group">
					<span class="input-group-text">
						<i class="fas fa-lock"></i>
					</span>
					<input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
					<span class="input-group-text" style="cursor: pointer;" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </span>
				</div>
				<div class="invalid-feedback">Please enter your password (min 6 characters).</div>
			</div>

			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

			<button type="submit" class="btn btn-login mb-3">
				<i class="fas fa-sign-in-alt me-2"></i>Sign In
			</button>

			</form>

		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// Form Validation
	(function() {
		'use strict';
		var forms = document.querySelectorAll('#loginForm');
		Array.prototype.slice.call(forms)
			.forEach(function(form) {
				form.addEventListener('submit', function(event) {
					if (!form.checkValidity()) {
						event.preventDefault();
						event.stopPropagation();
					}
					form.classList.add('was-validated');
				}, false);
			});
	})();

	function togglePassword() {
		var passwordInput = document.getElementById('password');
		var toggleIcon = document.getElementById('toggleIcon');

		if (passwordInput.type === 'password') {
			passwordInput.type = 'text';
			toggleIcon.classList.remove('fa-eye');
			toggleIcon.classList.add('fa-eye-slash');
		} else {
			passwordInput.type = 'password';
			toggleIcon.classList.remove('fa-eye-slash');
			toggleIcon.classList.add('fa-eye');
		}
	}

	setTimeout(function() {
		var alerts = document.querySelectorAll('.alert');
		alerts.forEach(function(alert) {
			var bsAlert = new bootstrap.Alert(alert);
			bsAlert.close();
		});
	}, 5000);
</script>
</body>
</html>
