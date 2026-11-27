<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url');
	}

	public function index()
	{
		if ($this->session->userdata('logged_in')) {
			redirect('dashboard');
		}
		$this->load->view('auth/login');
	}

	public function proses_login()
	{
		$username = trim($this->input->post('username', TRUE));
		$password = trim($this->input->post('password', TRUE));

		if ($username === '24111100035' && $password === '123456') {
			$session_data = array(
				'logged_in' => TRUE,
				'nama'      => 'Ajeng Siva Ardani',
				'nim'       => '24111100035',
				'prodi'     => 'Informatika',
				'role'      => 'Mahasiswa'
			);
			$this->session->set_userdata($session_data);
			redirect('dashboard');
		} else {
			$this->session->set_flashdata('error', 'NIM atau password salah.');
			redirect('auth');
		}
	}

	public function logout()
	{
		$this->session->unset_userdata(array('logged_in', 'nama', 'nim', 'prodi', 'role'));
		$this->session->sess_destroy();
		redirect('auth');
	}
}