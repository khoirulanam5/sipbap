<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penerima extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PenerimaModel', 'VerifikasiModel']);
        isAdmin();
    }

    public function index() {
        $data['title'] = 'Daftar Penerima Bantuan';
        $data['penerima'] = $this->PenerimaModel->getAll()->result();
        $data['verifikasi'] = $this->VerifikasiModel->getByStatus()->result(); 

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/penerima/index', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->form_validation->set_rules('id_verifikasi', 'ID Verifikasi', 'required');
        $this->form_validation->set_rules('no_sk', 'Nomor SK', 'required');
        $this->form_validation->set_rules('tgl_ditetapkan', 'Tanggal Ditetapkan', 'required');
        $this->form_validation->set_rules('status_penerima', 'Status Penerima', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Kesalahan input', icon:'warning'})</script>");
            redirect('admin/penerima');
        } else {
            $data = [
                'id_penerima'       => $this->PenerimaModel->generateId(),
                'id_verifikasi'     => $this->input->post('id_verifikasi'),
                'id_user'           => $this->session->userdata('id_user'),
                'no_sk'             => $this->input->post('no_sk'),
                'tgl_ditetapkan'     => $this->input->post('tgl_ditetapkan'),
                'status_penerima'   => $this->input->post('status_penerima')
            ];
            $this->PenerimaModel->save($data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data penerima berhasil ditetapkan', icon:'success'})</script>");
            redirect('admin/penerima');
        }
    }

    public function edit($id_penerima) {
        $this->form_validation->set_rules('id_verifikasi', 'ID Verifikasi', 'required');
        $this->form_validation->set_rules('no_sk', 'Nomor SK', 'required');
        $this->form_validation->set_rules('tgl_ditetapkan', 'Tanggal Ditetapkan', 'required');
        $this->form_validation->set_rules('status_penerima', 'Status Penerima', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Kesalahan input', icon:'warning'})</script>");
            redirect('admin/penerima');
        } else {
            $data = [
                'id_verifikasi'     => $this->input->post('id_verifikasi'),
                'id_user'           => $this->session->userdata('id_user'),
                'no_sk'             => $this->input->post('no_sk'),
                'tgl_ditetapkan'     => $this->input->post('tgl_ditetapkan'),
                'status_penerima'   => $this->input->post('status_penerima')
            ];
            $this->PenerimaModel->edit($id_penerima, $data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data Penerima berhasil diubah', icon:'success'})</script>");
            redirect('admin/penerima');
        }
    }

    public function delete($id_penerima) {
        $this->PenerimaModel->delete($id_penerima);
        $this->session->set_flashdata("message", "<script>Swal.fire({title:'Berhasil', text:'Data penerima berhasil dihapus', icon:'success'})</script>");
        redirect('admin/penerima');
    }
}