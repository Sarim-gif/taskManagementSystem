<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct() {
		parent::__construct();

		if(!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->model('Task_model');
	}

	public function index() {

		$user_id = $this->session->userdata('user_id');
		$search_term = $this->input->get('search');
		$filter_status = $this->input->get('status');

		$tasks = $this->Task_model->search_tasks($user_id, $search_term, $filter_status);

		$data = array(
			'title' 		=> 'Tasks List',
			'page' 			=> 'dashboard',
			'user_email' 	=> $this->session->userdata('email'),
			'user_id' 		=> $user_id,
			'tasks' 		=> $tasks,
			'statistics' 	=> $this->Task_model->get_tasks_statistics($user_id),
			'search_term' 	=> $search_term,
			'filter_status' => $filter_status
		);

		$this->load->view('dashboard/index', $data);
	}

	public function search() {
		$this->index();
	}

}
