<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - Student Management</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-4">
				<div class="card shadow-sm border-0 rounded-3">
					<div class="card-body p-4">
						<h4 class="fw-bold mb-1">Student Management</h4>
						<p class="text-muted small mb-4">Silakan login untuk masuk ke dashboard</p>

						<?php if ($this->session->flashdata('error')): ?>
							<div class="alert alert-danger py-2 small">
								<?= $this->session->flashdata('error'); ?>
							</div>
						<?php endif; ?>

						<form action="<?= site_url('auth/proses_login'); ?>" method="post">
							<div class="mb-3">
								<label class="form-label">NIM / Username</label>
								<input type="text" name="username" class="form-control" placeholder="24111100035" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Password</label>
								<input type="password" name="password" class="form-control" placeholder="••••••" required>
							</div>
							<button type="submit" class="btn btn-primary w-100">Masuk</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>