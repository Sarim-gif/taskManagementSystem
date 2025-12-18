</div>

<footer class="mt-5 py-3 text-center text-muted border-top">
	<div class="container">
		<p class="mb-0">
			&copy; Task Management System.
		</p>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
	setTimeout(function() {
		var alerts = document.querySelectorAll('.alert');
		alerts.forEach(function(alert) {
			var bsAlert = new bootstrap.Alert(alert);
			bsAlert.close();
		});
	}, 5000);

	document.querySelectorAll('a[href*="logout"]').forEach(function(link) {
		link.addEventListener('click', function(e) {
			if(!confirm('Are you sure you want to logout?')) {
				e.preventDefault();
			}
		});
	});
</script>
</body>
</html>
