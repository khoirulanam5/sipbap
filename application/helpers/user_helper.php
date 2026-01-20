<?php

	function isKepala() {
		$ci = get_instance();
		$role = $ci->session->userdata('role');
		if ($role != 'Kepala Dinas') {
			redirect('auth');
		}
	}

	function isAdmin() {
		$ci = get_instance();
		$role = $ci->session->userdata('role');
		if ($role != 'Admin Dinas') {
			redirect('auth');
		}
	}

	function isPetani() {
		$ci = get_instance();
		$role = $ci->session->userdata('role');
		if ($role != 'Petani/Kelompok Tani') {
			redirect('auth');
		}
	}