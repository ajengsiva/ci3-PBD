<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('avatar_initials')) {
	/**
	 * Mengambil maksimal 2 huruf inisial dari nama untuk avatar.
	 */
	function avatar_initials($name)
	{
		$clean = trim((string) $name);
		if ($clean === '') {
			return 'MS';
		}

		$parts = preg_split('/\s+/', $clean);
		$initials = '';

		foreach (array_slice($parts, 0, 2) as $part) {
			if ($part !== '') {
				$first_char = function_exists('mb_substr')
					? mb_substr($part, 0, 1, 'UTF-8')
					: substr($part, 0, 1);
				$initials .= strtoupper($first_char);
			}
		}

		return $initials !== '' ? $initials : 'MS';
	}
}

if (!function_exists('status_badge')) {
	/**
	 * Mengembalikan badge HTML Bootstrap sesuai status mahasiswa.
	 */
	function status_badge($status)
	{
		$label = trim((string) $status);
		$escaped = htmlspecialchars($label !== '' ? $label : 'Tidak Diketahui', ENT_QUOTES, 'UTF-8');

		switch (strtolower($label)) {
			case 'aktif':
				$class = 'text-bg-success';
				break;
			case 'cuti':
				$class = 'text-bg-warning';
				break;
			case 'lulus':
				$class = 'text-bg-primary';
				break;
			default:
				$class = 'text-bg-secondary';
				break;
		}

		return '<span class="badge ' . $class . '">' . $escaped . '</span>';
	}
}