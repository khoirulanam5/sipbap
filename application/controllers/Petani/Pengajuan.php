<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PengajuanModel', 'StockAlatModel', 'VerifikasiModel']);
        isPetani();
    }

    public function index() {
        $data['title'] = 'Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getByPetani()->result();
        $data['stockAlat'] = $this->StockAlatModel->getAll()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/petani/pengajuan/index', $data);
        $this->load->view('layouts/footer');
    }

    public function detail($id_pengajuan) {
        $data['title'] = 'Detail Pengajuan Bantuan';
        $data['pengajuan'] = $this->PengajuanModel->getById($id_pengajuan)->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/petani/pengajuan/detail', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->form_validation->set_rules('id_stock_alat', 'ID Stock Alat', 'required');
        $this->form_validation->set_rules('jumlah_alat', 'Jumlah Alat', 'required');
        $this->form_validation->set_rules('tgl_pengajuan', 'Tanggal Pengajuan', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Kesalahan input', icon:'warning'})</script>");
            redirect('petani/pengajuan');
        } else {
            // ====== KONFIG UPLOAD ======
            $config['upload_path']   = './assets/img/berkas/';
            $config['allowed_types'] = 'pdf|zip|jpg|jpeg|png';
            $config['max_size']      = 2048; // 2MB
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload');
            $this->upload->initialize($config);

            // ====== UPLOAD KTP ======
            if (!$this->upload->do_upload('ktp')) {
                $this->session->set_flashdata('message','<script>Swal.fire("Gagal", "Upload KTP gagal", "error")</script>');
                redirect('petani/pengajuan');
            }
            $ktp = $this->upload->data('file_name');

            // ====== UPLOAD KK ======
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('kk')) {
                $this->session->set_flashdata('message','<script>Swal.fire("Gagal", "Upload KK gagal", "error")</script>');
                redirect('petani/pengajuan');
            }
            $kk = $this->upload->data('file_name');

            // ====== UPLOAD SURAT PERMOHONAN ======
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('surat_permohonan')) {
                $this->session->set_flashdata('message','<script>Swal.fire("Gagal", "Upload Surat Permohonan gagal", "error")</script>');
                redirect('petani/pengajuan');
            }
            $surat_permohonan = $this->upload->data('file_name');

            $data = [
                'id_pengajuan'      => $this->PengajuanModel->generateId(),
                'id_petani'         => $this->session->userdata('id_petani'),
                'id_stock_alat'     => $this->input->post('id_stock_alat'),
                'ktp'               => $ktp,
                'kk'                => $kk,
                'surat_permohonan'  => $surat_permohonan,
                'jumlah_alat'       => $this->input->post('jumlah_alat'),
                'tgl_pengajuan'     => $this->input->post('tgl_pengajuan')
            ];
            $this->PengajuanModel->save($data);
            $id_pengajuan = $data['id_pengajuan'];

            $verifikasi = [
                'id_verifikasi' => $this->VerifikasiModel->generateId(),
                'id_pengajuan'  => $id_pengajuan,
                'status'        => '1'
            ];
            $this->VerifikasiModel->save($verifikasi);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Pengajuan berhasil dikirim', icon:'success'})</script>");
            redirect('petani/pengajuan');
        }
    }

    public function edit($id_pengajuan) {
        $this->form_validation->set_rules('id_stock_alat', 'ID Stock Alat', 'required');
        $this->form_validation->set_rules('jumlah_alat', 'Jumlah Alat', 'required');
        $this->form_validation->set_rules('tgl_pengajuan', 'Tanggal Pengajuan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                "message",
                "<script>Swal.fire({title:'Maaf', text:'Kesalahan input', icon:'warning'})</script>"
            );
            redirect('petani/pengajuan');
        }

        // ====== AMBIL DATA LAMA ======
        $pengajuan_lama = $this->PengajuanModel->getById($id_pengajuan)->row();
        if (!$pengajuan_lama) {
            $this->session->set_flashdata(
                "message",
                "<script>Swal.fire('Gagal','Data tidak ditemukan','error')</script>"
            );
            redirect('petani/pengajuan');
        }

        // ====== KONFIG UPLOAD ======
        $config['upload_path']   = './assets/img/berkas/';
        $config['allowed_types'] = 'pdf|zip|jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');

        // Default = file lama
        $ktp  = $pengajuan_lama->ktp;
        $kk   = $pengajuan_lama->kk;
        $surat_permohonan = $pengajuan_lama->surat_permohonan;

        // ====== HANDLE KTP ======
        $ktp = $pengajuan_lama->ktp;
        if (!empty($_FILES['ktp']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('ktp')) {
                @unlink('./assets/img/berkas/' . $ktp);
                $ktp = $this->upload->data('file_name');
            }
        }

        // ====== HANDLE KK ======
        $kk = $pengajuan_lama->kk;
        if (!empty($_FILES['kk']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('kk')) {
                @unlink('./assets/img/berkas/' . $kk);
                $kk = $this->upload->data('file_name');
            }
        }

        // ====== HANDLE SURAT PERMOHONAN ======
        $surat_permohonan = $pengajuan_lama->surat_permohonan;
        if (!empty($_FILES['surat_permohonan']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('surat_permohonan')) {
                @unlink('./assets/img/berkas/' . $surat_permohonan);
                $surat_permohonan = $this->upload->data('file_name');
            }
        }

        // ====== UPDATE DATA ======
        $data = [
            'id_stock_alat'     => $this->input->post('id_stock_alat'),
            'ktp'               => $ktp,
            'kk'                => $kk,
            'surat_permohonan'  => $surat_permohonan,
            'jumlah_alat'       => $this->input->post('jumlah_alat'),
            'tgl_pengajuan'     => $this->input->post('tgl_pengajuan')
        ];

        $this->PengajuanModel->edit($id_pengajuan, $data);

        $this->session->set_flashdata(
            "message",
            "<script>Swal.fire({title:'Berhasil', text:'Pengajuan berhasil diperbarui', icon:'success'})</script>"
        );
        redirect('petani/pengajuan');
    }

    public function delete($id_pengajuan) {
        // Ambil data pengajuan
        $pengajuan = $this->PengajuanModel->getById($id_pengajuan)->row();

        if (!$pengajuan) {
            $this->session->set_flashdata(
                "message",
                "<script>Swal.fire({title:'Gagal', text:'Data tidak ditemukan', icon:'error'})</script>"
            );
            redirect('petani/pengajuan');
        }

        // ====== HAPUS FILE KTP ======
        if (!empty($pengajuan->ktp) && file_exists('./assets/img/berkas/' . $pengajuan->ktp)) {
            unlink('./assets/img/berkas/' . $pengajuan->ktp);
        }

        // ====== HAPUS FILE KK ======
        if (!empty($pengajuan->kk) && file_exists('./assets/img/berkas/' . $pengajuan->kk)) {
            unlink('./assets/img/berkas/' . $pengajuan->kk);
        }

        // ====== HAPUS FILE SURAT PERMOHONAN ======
        if (!empty($pengajuan->surat_permohonan) && file_exists('./assets/img/berkas/' . $pengajuan->surat_permohonan)) {
            unlink('./assets/img/berkas/' . $pengajuan->surat_permohonan);
        }

        // ====== HAPUS DATA VERIFIKASI (JIKA ADA) ======
        $this->VerifikasiModel->delete($id_pengajuan);

        // ====== HAPUS DATA PENGAJUAN ======
        $this->PengajuanModel->delete($id_pengajuan);

        $this->session->set_flashdata(
            "message",
            "<script>Swal.fire({title:'Berhasil', text:'Data pengajuan bantuan berhasil dihapus', icon:'success'})</script>"
        );

        redirect('petani/pengajuan');
    }
}