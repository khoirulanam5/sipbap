<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PengajuanModel', 'VerifikasiModel']);
        isAdmin();
    }

    public function index() {
        $data['title'] = 'Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getAll()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/pengajuan/index', $data);
        $this->load->view('layouts/footer');
    }

    public function detail($id_pengajuan) {
        $data['title'] = 'Detail Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getById($id_pengajuan)->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/pengajuan/detail', $data);
        $this->load->view('layouts/footer');
    }

    public function verifikasi($id_pengajuan) {
        $this->VerifikasiModel->verifikasiAdmin($id_pengajuan);
        $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Pengajuan bantuan berhasil diverifikasi', icon:'success'})</script>");
        return redirect('admin/pengajuan/detail/' . $id_pengajuan);
    }

    public function tolak($id_pengajuan) {
        $this->VerifikasiModel->tolak($id_pengajuan);
        $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Pengajuan bantuan ditolak', icon:'success'})</script>");
        return redirect('admin/pengajuan/detail/' . $id_pengajuan);
    }
}