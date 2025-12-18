<?php $this->load->view('templates/header'); ?>

	<div class="row mb-4">
		<div class="col-md-3 col-sm-6 mb-3">
			<div class="card text-white bg-primary">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h6 class="card-title mb-0">Total Tasks</h6>
							<h2 class="mb-0"><?php echo $statistics['total']; ?></h2>
						</div>
						<i class="fas fa-tasks fa-2x opacity-50"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6 mb-3">
			<div class="card text-white bg-success">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h6 class="card-title mb-0">Completed</h6>
							<h2 class="mb-0"><?php echo $statistics['completed']; ?></h2>
						</div>
						<i class="fas fa-check-circle fa-2x opacity-50"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6 mb-3">
			<div class="card text-white bg-warning">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h6 class="card-title mb-0">In Progress</h6>
							<h2 class="mb-0"><?php echo $statistics['in_progress']; ?></h2>
						</div>
						<i class="fas fa-spinner fa-2x opacity-50"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6 mb-3">
			<div class="card text-white bg-danger">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h6 class="card-title mb-0">Overdue</h6>
							<h2 class="mb-0"><?php echo $statistics['overdue']; ?></h2>
						</div>
						<i class="fas fa-exclamation-circle fa-2x opacity-50"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="card mb-4">
				<div class="card-header bg-primary text-white">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h4 class="mb-0">
							<i class="fas fa-tasks"></i> Tasks List
							<?php if(!empty($tasks)): ?>
								<small class="fs-6 fw-normal">(Result: <?php echo count($tasks); ?>)</small>
							<?php endif; ?>
						</h4>
						<button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
							<i class="fas fa-plus"></i> Add New Task
						</button>
					</div>

					<form id="searchFilterForm" method="GET" action="<?php echo base_url('dashboard/search'); ?>" class="row g-2">
						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
								<input type="text" class="form-control" id="searchTitle" name="search" placeholder="Search by task title..." value="<?php echo isset($search_term) ? htmlspecialchars($search_term) : ''; ?>" aria-label="Search by title">
							</div>
						</div>
						<div class="col-md-4">
							<select class="form-select" id="filterStatus" name="status">
								<option value="">All Status</option>
								<option value="pending" <?php echo (isset($filter_status) && $filter_status == 'pending') ? 'selected' : ''; ?>>Pending</option>
								<option value="in_progress" <?php echo (isset($filter_status) && $filter_status == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
								<option value="completed" <?php echo (isset($filter_status) && $filter_status == 'completed') ? 'selected' : ''; ?>>Completed</option>
							</select>
						</div>
						<div class="col-md-2">
							<button type="submit" class="btn btn-light w-100">
								<i class="fas fa-filter"></i> Search
							</button>
						</div>
						<?php if(isset($search_term) && !empty($search_term) || isset($filter_status) && !empty($filter_status)): ?>
							<div class="col-md-2">
								<a href="<?php echo base_url('dashboard'); ?>" class="btn btn-outline-light w-100">
									<i class="fas fa-times"></i> Clear Filters
								</a>
							</div>
						<?php endif; ?>
					</form>
				</div>
				<div class="card-body">
					<?php if(empty($tasks)): ?>
						<div class="text-center py-5">
							<i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
							<h5>No tasks found</h5>
							<p class="text-muted">You don't have any tasks yet. Create your first task!</p>
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
								<i class="fas fa-plus"></i> Add New Task
							</button>
						</div>
					<?php else: ?>
						<div class="table-responsive">
							<table class="table table-hover">
								<thead class="table-light">
								<tr>
									<th scope="col">#</th>
									<th scope="col">Title</th>
									<th scope="col">Status</th>
									<th scope="col">Priority</th>
									<th scope="col">Due Date</th>
									<th scope="col">Actions</th>
								</tr>
								</thead>
								<tbody>
								<?php foreach($tasks as $index => $task): ?>
									<tr>
										<th scope="row"><?php echo $index + 1; ?></th>
										<td>
											<strong><?php echo htmlspecialchars($task->title); ?></strong>
											<?php if($task->description): ?>
												<br>
												<small class="text-muted"><?php echo substr(htmlspecialchars($task->description), 0, 50); ?><?php echo strlen($task->description) > 50 ? '...' : ''; ?></small>
											<?php endif; ?>
										</td>
										<td>
											<?php
											$status_badges = [
												'pending' => 'secondary',
												'in_progress' => 'warning',
												'completed' => 'success'
											];
											$status_text = [
												'pending' => 'Pending',
												'in_progress' => 'In Progress',
												'completed' => 'Completed'
											];
											?>
											<span class="badge bg-<?php echo $status_badges[$task->status]; ?>">
                                            <?php echo $status_text[$task->status]; ?>
                                        </span>
										</td>
										<td>
											<?php
											$priority_colors = [
												'high' => 'danger',
												'medium' => 'warning',
												'low' => 'success'
											];
											$priority_text = [
												'high' => 'High',
												'medium' => 'Medium',
												'low' => 'Low'
											];
											?>
											<span class="badge bg-<?php echo $priority_colors[$task->priority]; ?>">
                                            <i class="fas fa-flag"></i> <?php echo $priority_text[$task->priority]; ?>
                                        </span>
										</td>
										<td>
											<?php
											if($task->due_date) {
												$due_date = date('M d, Y', strtotime($task->due_date));
												$today = date('Y-m-d');
												$due = $task->due_date;

												if($task->status == 'completed') {
													echo '<span class="text-success">' . $due_date . '</span>';
												} elseif($due < $today) {
													echo '<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' . $due_date . ' (Overdue)</span>';
												} elseif($due == $today) {
													echo '<span class="text-warning"><i class="fas fa-clock"></i> ' . $due_date . ' (Today)</span>';
												} else {
													echo '<span class="text-muted">' . $due_date . '</span>';
												}
											} else {
												echo '<span class="text-muted">No due date</span>';
											}
											?>
										</td>
										<td>
											<div class="btn-group btn-group-sm" role="group">
												<button type="button" class="btn btn-outline-primary"
														onclick="viewTask(<?php echo $task->id; ?>)">
													<i class="fas fa-eye"></i>
												</button>
												<button type="button" class="btn btn-outline-success quick-action-btn"
														onclick="editTask(<?php echo $task->id; ?>)"
														title="Edit Task">
													<i class="fas fa-edit"></i>
												</button>
												<button type="button" class="btn btn-outline-danger"
														onclick="deleteTask(<?php echo $task->id; ?>)">
													<i class="fas fa-trash"></i>
												</button>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form id="addTaskForm" action="<?php echo base_url('tasks/create'); ?>" method="POST">
					<div class="modal-header">
						<h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="taskTitle" class="form-label">Title <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="taskTitle" name="title" required>
						</div>
						<div class="mb-3">
							<label for="taskDescription" class="form-label">Description <span class="text-danger">*</span></label>
							<textarea class="form-control" id="taskDescription" name="description" rows="3" required></textarea>
						</div>
						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="taskPriority" class="form-label">Priority <span class="text-danger">*</span></label>
								<select class="form-select" id="taskPriority" name="priority">
									<option value="low">Low</option>
									<option value="medium" selected>Medium</option>
									<option value="high">High</option>
								</select>
							</div>
							<div class="col-md-6 mb-3">
								<label for="taskDueDate" class="form-label">Due Date <span class="text-danger">*</span></label>
								<input type="date" class="form-control" id="taskDueDate" name="due_date" required>
							</div>
						</div>
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary">Save</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="viewTaskModal" tabindex="-1" aria-labelledby="viewTaskModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="viewTaskModalLabel">Task Details</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="taskDetails">
					<!-- Task details -->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="editTaskForm" action="" method="POST">
				<div class="modal-header">
					<h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label for="editTaskTitle" class="form-label">Title <span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="editTaskTitle" name="title" required>
					</div>
					<div class="mb-3">
						<label for="editTaskDescription" class="form-label">Description <span class="text-danger">*</span></label>
						<textarea class="form-control" id="editTaskDescription" name="description" rows="3" required></textarea>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label for="editTaskPriority" class="form-label">Priority <span class="text-danger">*</span></label>
							<select class="form-select" id="editTaskPriority" name="priority" required>
								<option value="low">Low</option>
								<option value="medium">Medium</option>
								<option value="high">High</option>
							</select>
						</div>
						<div class="col-md-6 mb-3">
							<label for="editTaskStatus" class="form-label">Status <span class="text-danger">*</span></label>
							<select class="form-select" id="editTaskStatus" name="status" required>
								<option value="pending">Pending</option>
								<option value="in_progress">In Progress</option>
								<option value="completed">Completed</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-3">
							<label for="editTaskDueDate" class="form-label">Due Date <span class="text-danger">*</span></label>
							<input type="date" class="form-control" id="editTaskDueDate" name="due_date" required>
						</div>
					</div>
					<input type="hidden" name="task_id" id="editTaskId">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Update</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {

		$('.clear-search').on('click', function() {
			$('#searchTitle').val('');
			$('#searchFilterForm').submit();
		});

		$('.reset-filters').on('click', function() {
			$('#searchTitle').val('');
			$('#filterStatus').val('');
			$('#searchFilterForm').submit();
		});

		window.editTask = function(taskId) {
			$.ajax({
				url: '<?php echo base_url("tasks/view/"); ?>' + taskId,
				type: 'GET',
				dataType: 'json',
				success: function(data) {
					if (data.success) {
						const task = data.task;

						$('#editTaskId').val(task.id);
						$('#editTaskTitle').val(task.title);
						$('#editTaskDescription').val(task.description || '');
						$('#editTaskPriority').val(task.priority);
						$('#editTaskStatus').val(task.status);

						// Format due date for input[type=date]
						if (task.due_date) {
							const dueDate = new Date(task.due_date);
							const formattedDate = dueDate.toISOString().split('T')[0];
							$('#editTaskDueDate').val(formattedDate);
						} else {
							$('#editTaskDueDate').val('');
						}

						// Update form action
						$('#editTaskForm').attr('action', '<?php echo base_url("tasks/update/"); ?>' + task.id);

						// Show modal
						$('#editTaskModal').modal('show');
					} else {
						showAlert('Error loading task for editing: ' + data.message, 'danger');
					}
				},
				error: function(xhr, status, error) {
					console.error('Error:', error);
					showAlert('Error loading task for editing', 'danger');
				}
			});
		};

		$('#editTaskForm').on('submit', function(e) {
			e.preventDefault();

			var form = $(this);
			var formData = $(this).serialize(); // Simple serialize

			// Show loading
			var submitBtn = form.find('button[type="submit"]');
			var originalText = submitBtn.html();
			submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...');
			submitBtn.prop('disabled', true);

			$.ajax({
				url: form.attr('action'),
				type: 'POST',
				data: formData,
				dataType: 'json',
				success: function(data) {
					submitBtn.html(originalText);
					submitBtn.prop('disabled', false);

					if (data.success) {
						$('#editTaskModal').modal('hide');
						showAlert('Task updated successfully!', 'success');
						setTimeout(function() {
							location.reload();
						}, 1500);
					} else {
						showAlert('Error: ' + data.message, 'danger');
					}
				},
				error: function(xhr, status, error) {
					submitBtn.html(originalText);
					submitBtn.prop('disabled', false);

					console.error('Error details:', {
						status: xhr.status,
						statusText: xhr.statusText,
						responseText: xhr.responseText,
						error: error
					});

					showAlert('Error updating task. Please try again.', 'danger');
				}
			});
		});

	});

	function viewTask(taskId) {
		fetch('<?php echo base_url("tasks/view/"); ?>' + taskId)
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					const task = data.task;

					// Format due date
					let dueDate = task.due_date ? new Date(task.due_date).toLocaleDateString('en-US', {
						year: 'numeric',
						month: 'short',
						day: 'numeric'
					}) : 'Not set';

					// Format created date
					let createdDate = new Date(task.created_at).toLocaleDateString('en-US', {
						year: 'numeric',
						month: 'short',
						day: 'numeric',
						hour: '2-digit',
						minute: '2-digit'
					});

					// Priority badge
					const priorityBadges = {
						high: '<span class="badge bg-danger">High Priority</span>',
						medium: '<span class="badge bg-warning">Medium Priority</span>',
						low: '<span class="badge bg-success">Low Priority</span>'
					};

					// Status badge
					const statusBadges = {
						pending: '<span class="badge bg-secondary">Pending</span>',
						in_progress: '<span class="badge bg-warning">In Progress</span>',
						completed: '<span class="badge bg-success">Completed</span>'
					};

					// Build HTML
					const html = `
                        <h5>${task.title}</h5>
                        <p>${task.description || '<em>No description</em>'}</p>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <strong>Priority:</strong><br>
                                ${priorityBadges[task.priority]}
                            </div>
                            <div class="col-6">
                                <strong>Status:</strong><br>
                                ${statusBadges[task.status]}
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Due Date:</strong><br>
                                ${dueDate}
                            </div>
                            <div class="col-6">
                                <strong>Created:</strong><br>
                                ${createdDate}
                            </div>
                        </div>
                    `;

					document.getElementById('taskDetails').innerHTML = html;

					// Show modal
					const modal = new bootstrap.Modal(document.getElementById('viewTaskModal'));
					modal.show();
				} else {
					alert('Error loading task details');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('Error loading task details');
			});
	}

	function deleteTask(taskId) {
		if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
			fetch('<?php echo base_url("tasks/delete/"); ?>' + taskId, {
				method: 'DELETE',
				headers: {
					'X-CSRF-TOKEN': '<?php echo $this->security->get_csrf_hash(); ?>',
					'Content-Type': 'application/json'
				}
			})
				.then(response => response.json())
				.then(data => {
					if (data.success) {
						// Show success message
						showAlert('Task deleted successfully!', 'success');
						// Reload after 1 second
						setTimeout(() => location.reload(), 1000);
					} else {
						showAlert('Error deleting task: ' + data.message, 'danger');
					}
				})
				.catch(error => {
					console.error('Error:', error);
					showAlert('Error deleting task', 'danger');
				});
		}
	}

	function showAlert(message, type = 'info') {
		// Remove existing alerts
		const existingAlerts = document.querySelectorAll('.custom-alert');
		existingAlerts.forEach(alert => alert.remove());

		// Create alert element
		const alertDiv = document.createElement('div');
		alertDiv.className = `alert alert-${type} alert-dismissible fade show custom-alert`;
		alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

		// Style for fixed position
		alertDiv.style.position = 'fixed';
		alertDiv.style.top = '20px';
		alertDiv.style.right = '20px';
		alertDiv.style.zIndex = '9999';
		alertDiv.style.minWidth = '300px';

		// Add to body
		document.body.appendChild(alertDiv);

		// Auto dismiss after 3 seconds
		setTimeout(() => {
			if (alertDiv.parentElement) {
				const bsAlert = new bootstrap.Alert(alertDiv);
				bsAlert.close();
			}
		}, 3000);
	}

	document.getElementById('addTaskForm')?.addEventListener('submit', function(e) {
		e.preventDefault();

		const formData = new FormData(this);

		fetch(this.action, {
			method: 'POST',
			body: formData
		})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					// Close modal
					const modal = bootstrap.Modal.getInstance(document.getElementById('addTaskModal'));
					modal.hide();

					// Show success message
					showAlert('Task created successfully!', 'success');

					// Reload page after 1 second
					setTimeout(() => location.reload(), 1000);
				} else {
					showAlert('Error creating task: ' + data.message, 'danger');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				showAlert('Error creating task', 'danger');
			});
	});

</script>

<?php $this->load->view('templates/footer'); ?>
