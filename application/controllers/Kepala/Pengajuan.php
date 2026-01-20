<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PengajuanModel', 'VerifikasiModel', 'StockAlatModel']);
        isKepala();
    }

    public function index() {
        $data['title'] = 'Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getAll()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/kepala/pengajuan/index', $data);
        $this->load->view('layouts/footer');
    }

    public function detail($id_pengajuan) {
        $data['title'] = 'Detail Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getById($id_pengajuan)->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/kepala/pengajuan/detail', $data);
        $this->load->view('layouts/footer');
    }

    public function print($id_pengajuan) {
        $data['val'] = $this->PengajuanModel->getById($id_pengajuan)->row();
        $this->load->view('pages/kepala/pengajuan/print', $data);
    }

    public function verifikasi($id_pengajuan) {
        $this->db->trans_begin();

        // Ambil data pengajuan + stock alat
        $pengajuan = $this->PengajuanModel->getById($id_pengajuan)->row();

        if (!$pengajuan) {
            $this->session->set_flashdata("message",
                "<script>Swal.fire('Gagal','Data pengajuan tidak ditemukan','error')</script>");
            return redirect('kepala/pengajuan');
        }

        // Validasi stok
        if ($pengajuan->stock < $pengajuan->jumlah_alat) {
            $this->session->set_flashdata("message",
                "<script>Swal.fire('Gagal','Stok alat tidak mencukupi','error')</script>");
            return redirect('kepala/pengajuan/detail/' . $id_pengajuan);
        }

        // Kurangi stok
        $sisa_stock = $pengajuan->stock - $pengajuan->jumlah_alat;

        $this->StockAlatModel->updateStock(
            $pengajuan->id_stock_alat,
            $sisa_stock
        );

        // Update status verifikasi kepala
        $this->VerifikasiModel->verifikasiKepala($id_pengajuan);

        // Commit / rollback
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata("message",
                "<script>Swal.fire('Gagal','Terjadi kesalahan sistem','error')</script>");
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata("message",
                "<script>Swal.fire('Berhasil','Pengajuan berhasil diverifikasi & stok dikurangi','success')</script>");
        }

        return redirect('kepala/pengajuan/detail/' . $id_pengajuan);
    }

    public function tolak($id_pengajuan) {
        $this->VerifikasiModel->tolak($id_pengajuan);
        $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Pengajuan bantuan ditolak', icon:'success'})</script>");
        return redirect('kepala/pengajuan/detail/' . $id_pengajuan);
    }
}