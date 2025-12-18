<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->model('User_model');
		$this->load->library('form_validation');
	}
	public function login() {
		if($this->session->userdata('logged_in')) {
			redirect('dashboard');
		}
		$data['title'] = 'Login';
		$this->load->view('auth/login', $data);
	}
	public function process_login() {

		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

		if($this->form_validation->run() == FALSE) {
			// Validation failed
			$this->login();
		} else {

			$email = $this->input->post('email', TRUE);
			$password = $this->input->post('password', TRUE);
			$user = $this->User_model->get_user_by_email($email);

			if($user && password_verify($password, $user->password)) {
				// Login successful
				$session_data = array(
					'user_id' 	=> $user->id,
					'email' 	=> $user->email,
					'logged_in' => TRUE
				);
				$this->session->set_userdata($session_data);

				// Set success message
				$this->session->set_flashdata('success', 'Login successful!');
//				redirect('dashboard');
				redirect(base_url('dashboard'));
			} else {
				// Login failed
				$this->session->set_flashdata('error', 'Invalid email or password');
				redirect(base_url('auth/login'));
			}
		}
	}
	public function logout() {
		// Destroy sessions
		$this->session->unset_userdata('user_id');
		$this->session->unset_userdata('email');
		$this->session->unset_userdata('logged_in');
		$this->session->sess_destroy();

		$this->session->set_flashdata('success', 'You have been logged out successfully');
		redirect('auth/login');

	}

}
