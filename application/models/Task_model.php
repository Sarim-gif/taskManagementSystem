<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	// Get task by ID
	public function get_task($task_id, $user_id = null) {
		if ($user_id) {
			$this->db->where('user_id', $user_id);
		}
		$this->db->where('id', $task_id);
		return $this->db->get('tasks')->row();
	}

	// Add new task
	public function create_task($data) {
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('tasks', $data);
		return $this->db->insert_id();
	}

	// Update specific task
	public function update_task($task_id, $data, $user_id = null) {
		if ($user_id) {
			$this->db->where('user_id', $user_id);
		}
		$this->db->where('id', $task_id);
		$this->db->update('tasks', $data);
		return $this->db->affected_rows();
	}

	// Delete specific task
	public function delete_task($task_id, $user_id = null) {
		if ($user_id) {
			$this->db->where('user_id', $user_id);
		}
		$this->db->where('id', $task_id);
		$this->db->delete('tasks');
		return $this->db->affected_rows();
	}

	// Get tasks all stats
	public function get_tasks_statistics($user_id) {

		$statistics = [
			'total' 		=> 0,
			'completed' 	=> 0,
			'pending' 		=> 0,
			'in_progress' 	=> 0,
			'overdue' 		=> 0,
			'high_priority' => 0,
			'medium_priority' => 0,
			'low_priority' 	=> 0
		];

		$this->db->select('COUNT(*) as total');
		$this->db->where('user_id', $user_id);
		$statistics['total'] = $this->db->get('tasks')->row()->total;

		$this->db->select('status, COUNT(*) as count');
		$this->db->where('user_id', $user_id);
		$this->db->group_by('status');
		$status_counts = $this->db->get('tasks')->result_array();

		foreach ($status_counts as $row) {
			$statistics[$row['status']] = $row['count'];
		}

		$this->db->select('priority, COUNT(*) as count');
		$this->db->where('user_id', $user_id);
		$this->db->group_by('priority');
		$priority_counts = $this->db->get('tasks')->result_array();

		foreach ($priority_counts as $row) {
			$statistics[$row['priority'] . '_priority'] = $row['count'];
		}

		$this->db->select('COUNT(*) as count');
		$this->db->where('user_id', $user_id);
		$this->db->where('due_date <', date('Y-m-d'));
		$this->db->where('status !=', 'completed');
		$overdue = $this->db->get('tasks')->row();
		$statistics['overdue'] = $overdue ? $overdue->count : 0;

		return $statistics;
	}

	// Search tasks with filters
	public function search_tasks($user_id, $search_term = null, $status = null) {
		$this->db->where('user_id', $user_id);

		if (!empty($search_term)) {
			$this->db->group_start();
			$this->db->like('title', $search_term);
			$this->db->or_like('description', $search_term);
			$this->db->group_end();
		}

		if (!empty($status) && $status != 'all') {
			$this->db->where('status', $status);
		}

		$this->db->order_by('due_date', 'ASC');
		$this->db->order_by('priority', 'DESC');

		return $this->db->get('tasks')->result();
	}

	// Get filters/results count
	public function get_filtered_counts($user_id, $search_term = null, $status = null) {
		$this->db->where('user_id', $user_id);

		// Apply search filter
		if (!empty($search_term)) {
			$this->db->group_start();
			$this->db->like('title', $search_term);
			$this->db->or_like('description', $search_term);
			$this->db->group_end();
		}

		if (!empty($status) && $status != 'all') {
			$this->db->where('status', $status);
		}

		return $this->db->count_all_results('tasks');
	}
}
