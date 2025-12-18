<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

	public function __construct() {
		parent::__construct();

		if(!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->model('Task_model');
		$this->load->helper('url');
	}

	// Show all tasks
	public function view($task_id) {
		$user_id = $this->session->userdata('user_id');
		$task = $this->Task_model->get_task($task_id, $user_id);

		if($task) {
			echo json_encode([
				'success' 	=> true,
				'task' 		=> $task
			]);
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'Task not found'
			]);
		}
	}

	// Add new task
	public function create() {
		$user_id = $this->session->userdata('user_id');

		$data = [
			'user_id' 		=> $user_id,
			'title' 		=> $this->input->post('title'),
			'description' 	=> $this->input->post('description'),
			'priority' 		=> $this->input->post('priority') ?: 'medium',
			'status' 		=> 'pending',
			'due_date' 		=> $this->input->post('due_date')
		];

		$task_id = $this->Task_model->create_task($data);

		if($task_id) {
			echo json_encode([
				'success' => true,
				'message' => 'Task created successfully'
			]);
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'Failed to create task'
			]);
		}
	}

	// Update specific task
	public function update($task_id) {

		$user_id = $this->session->userdata('user_id');
		$title = $this->input->post('title', TRUE);
		$description = $this->input->post('description', TRUE);
		$priority = $this->input->post('priority', TRUE);
		$status = $this->input->post('status', TRUE);
		$due_date = $this->input->post('due_date', TRUE);

		$data = [
			'title' => $title,
			'description' => $description,
			'priority' => $priority,
			'status' => $status,
			'due_date' => $due_date
		];

		$data = array_filter($data);

		$affected = $this->Task_model->update_task($task_id, $data, $user_id);
//		echo '<pre>';print_r($affected);echo '</pre>';
		$response = [
			'success' => true,
			'message' => 'Task updated successfully'
		];

		// Return JSON response
		$this->output->set_content_type('application/json')->set_output(json_encode($response));
	}

	// Delete specifc task
	public function delete($task_id) {
		$user_id = $this->session->userdata('user_id');

		$affected = $this->Task_model->delete_task($task_id, $user_id);

		if($affected) {
			echo json_encode([
				'success' => true,
				'message' => 'Task deleted successfully'
			]);
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'Failed to delete task'
			]);
		}
	}

}
