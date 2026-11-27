<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mahasiswa_model
 *
 * Model sederhana yang menyediakan data mahasiswa dummy.
 * Praktikum ini sengaja tidak menggunakan database agar fokus
 * pembelajaran tetap pada integrasi Bootstrap dan pemisahan template.
 */
class Mahasiswa_model extends CI_Model {

	/**
	 * Seluruh data mahasiswa dummy.
	 *
	 * @return array
	 */
	public function get_all()
	{
		return $this->data_mahasiswa();
	}

	/**
	 * Mengambil sejumlah data terbaru (diurutkan dari NIM terbesar).
	 *
	 * @param int $limit
	 * @return array
	 */
	public function get_latest($limit = 5)
	{
		$mahasiswa = $this->data_mahasiswa();

		// Urutkan dari NIM terbesar, lalu ambil sejumlah $limit data.
		usort($mahasiswa, function ($a, $b) {
			return strcmp($b['nim'], $a['nim']);
		});

		return array_slice($mahasiswa, 0, (int) $limit);
	}

	/**
	 * Mengambil data mahasiswa dengan pagination sederhana.
	 *
	 * @param int $limit
	 * @param int $offset
	 * @return array
	 */
	public function get_paginated($limit, $offset)
	{
		return array_slice($this->data_mahasiswa(), (int) $offset, (int) $limit);
	}

	/**
	 * Menghitung seluruh mahasiswa.
	 *
	 * @return int
	 */
	public function count_all()
	{
		return count($this->data_mahasiswa());
	}

	/**
	 * Menghitung mahasiswa berdasarkan status.
	 *
	 * @param string $status
	 * @return int
	 */
	public function count_by_status($status)
	{
		$jumlah = 0;

		foreach ($this->data_mahasiswa() as $row)
		{
			if ($row['status'] === $status)
			{
				$jumlah++;
			}
		}

		return $jumlah;
	}

	/**
	 * Data dummy mahasiswa.
	 *
	 * Pada aplikasi nyata, method ini diganti dengan query database,
	 * misalnya: $this->db->get('mahasiswa')->result_array();
	 *
	 * @return array
	 */
	private function data_mahasiswa()
	{
		return array(
			array(
				'nim'    => '24111100035',
				'nama'   => 'Ajeng Siva Ardani',
				'prodi'  => 'Informatika',
				'email'  => 'ajengsiva90@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100067',
				'nama'   => 'Fauziyyah',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'fauzzyh123@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100011',
				'nama'   => 'Theo Anggara',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'theoaggra667@example.com',
				'status' => 'Cuti',
			),
			array(
				'nim'    => '24111100000',
				'nama'   => 'jin & jun',
				'prodi'  => 'Informatika',
				'email'  => 'jinjun6767@example.com',
				'status' => 'Lulus',
			),
			array(
				'nim'    => '24111100081',
				'nama'   => 'Dedi mikasa',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'dedimkss44@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100019',
				'nama'   => 'Fitri Handayani',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'fitri.handayani@example.com',
				'status' => 'Non-Aktif',
			),
			array(
				'nim'    => '24111100077',
				'nama'   => 'Gilang Ramadhan',
				'prodi'  => 'Informatika',
				'email'  => 'gilang.ramadhan@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100099',
				'nama'   => 'Sawit Subianto',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'sssusaww@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100022',
				'nama'   => 'Gibran Kuliah Dimana',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'fufufafa@example.com',
				'status' => 'Cuti',
			),
			array(
				'nim'    => '24111100021',
				'nama'   => 'Selvia Sakera',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'sakeraslvv@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100045',
				'nama'   => 'Nova Amanda',
				'prodi'  => 'Informatika',
				'email'  => 'novamnd@example.com',
				'status' => 'Lulus',
			),
			array(
				'nim'    => '24111100008',
				'nama'   => 'Dealova',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'dlova@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '2200001122',
				'nama'   => 'Muhammad Rizky Pratama',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'rizky.pratama@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '24111100088',
				'nama'   => 'Reagan Lauliucyus',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'reaganlwcy@example.com',
				'status' => 'Non-Aktif',
			),
		);
	}
}
