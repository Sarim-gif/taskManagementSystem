<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('is_logged_in')) {
	function is_logged_in() {
		$CI =& get_instance();
		return $CI->session->userdata('logged_in');
	}
}

if (!function_exists('require_login')) {
	function require_login() {
		if (!is_logged_in()) {
			redirect('auth/login');
		}
	}
}

if (!function_exists('get_user_id')) {
	function get_user_id() {
		$CI =& get_instance();
		return $CI->session->userdata('user_id');
	}
}

if (!function_exists('get_user_email')) {
	function get_user_email() {
		$CI =& get_instance();
		return $CI->session->userdata('email');
	}
}
