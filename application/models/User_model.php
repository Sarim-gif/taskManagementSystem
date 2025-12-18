<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	// Get user by email
	public function get_user_by_email($email) {
		$this->db->where('email', $email);
		$query = $this->db->get('users');
		return $query->row();
	}

	// Create new user (for registration if needed)
	public function create_user($data) {
		// Hash password
		$data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
		$data['created_at'] = date('Y-m-d H:i:s');

		$this->db->insert('users', $data);
		return $this->db->insert_id();
	}

	// Verify user credentials
	public function verify_user($email, $password) {
		$user = $this->get_user_by_email($email);

		if($user && password_verify($password, $user->password)) {
			return $user;
		}
		return false;
	}

	// Check if email exists
	public function email_exists($email) {
		$this->db->where('email', $email);
		$query = $this->db->get('users');
		return $query->num_rows() > 0;
	}
}
