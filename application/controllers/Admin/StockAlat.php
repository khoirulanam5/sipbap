<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StockAlat extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['StockAlatModel']);
        isAdmin();
    }

    public function index() {
        $data['title'] = 'Data Stock Alat';
        $data['stock_alat'] = $this->StockAlatModel->getAll()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/stock_alat/index', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->form_validation->set_rules('nama_alat', 'Nama Alat', 'required');
        $this->form_validation->set_rules('jenis_alat', 'Jenis Alat', 'required');
        $this->form_validation->set_rules('spesifikasi', 'Spesifikasi Alat', 'required');
        $this->form_validation->set_rules('stock', 'Jumlah Alat', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Periksa kembali inputan anda', icon:'warning'})</script>");
            redirect('admin/stockalat');
        } else {
            $data = [
                'id_stock_alat' => $this->StockAlatModel->generateId(),
                'nama_alat' => $this->input->post('nama_alat'),
                'jenis_alat' => $this->input->post('jenis_alat'),
                'spesifikasi' => $this->input->post('spesifikasi'),
                'stock' => $this->input->post('stock')
            ];
            $this->StockAlatModel->save($data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil ditambahkan', icon:'success'})</script>");
            redirect('admin/stockalat');
        }
    }

    public function edit($id_stock_alat) {
        $this->form_validation->set_rules('nama_alat', 'Nama Alat', 'required');
        $this->form_validation->set_rules('jenis_alat', 'Jenis Alat', 'required');
        $this->form_validation->set_rules('spesifikasi', 'Spesifikasi Alat', 'required');
        $this->form_validation->set_rules('stock', 'Jumlah Alat', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Periksa kembali inputan anda', icon:'warning'})</script>");
            redirect('admin/stockalat');
        } else {
            $data = [
                'nama_alat' => $this->input->post('nama_alat'),
                'jenis_alat' => $this->input->post('jenis_alat'),
                'spesifikasi' => $this->input->post('spesifikasi'),
                'stock' => $this->input->post('stock')
            ];
            $this->StockAlatModel->edit($id_stock_alat, $data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil diubah', icon:'success'})</script>");
            redirect('admin/stockalat');
        }
    }

    public function delete($id_stock_alat) {
        $this->StockAlatModel->delete($id_stock_alat);
        $this->session->set_flashdata("message", "<script>Swal.fire({title:'Berhasil', text:'Data berhasil dihapus', icon:'success'})</script>");
        redirect('admin/stockalat');
    }  
}