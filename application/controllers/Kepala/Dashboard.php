<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PengajuanModel', 'VerifikasiModel', 'PetaniModel']);
        isKepala();
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['menunggu'] = count($this->db->get_where('tb_verifikasi', ['status' => '1'])->result());
        $data['verifikasi_admin'] = count($this->db->get_where('tb_verifikasi', ['status' => '2'])->result());
        $data['verifikasi_kepala'] = count($this->db->get_where('tb_verifikasi', ['status' => '3'])->result());
        $data['penerima'] = count($this->db->get('tb_penerima')->result());

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/kepala/dashboard/index', $data);
        $this->load->view('layouts/footer');
    }
}