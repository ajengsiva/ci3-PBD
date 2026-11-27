<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata('logged_in')) {
			redirect('auth');
		}
	}

	public function index()
	{
		if ($this->input->method() === 'post')
		{
			$this->session->set_flashdata(
				'success',
				'Perubahan profil berhasil divalidasi. Mode demo: data belum disimpan ke database.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			'profil'      => array(
				'nim'      => $this->session->userdata('nim') ?: '24111100035',
				'nama'     => $this->session->userdata('nama') ?: 'Ajeng Siva Ardani',
				'prodi'    => $this->session->userdata('prodi') ?: 'Informatika',
				'email'    => 'ajengsiva90@example.com',
				'telepon'  => '0812-9176-2460',
				'angkatan' => '2024',
				'semester' => 'Ganjil 2026/2027',
				'status'   => 'Aktif',
				'alamat'   => 'Jl. Sonosewu No. 10, Yogyakarta',
			),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('profil/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}