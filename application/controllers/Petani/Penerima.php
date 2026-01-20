<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penerima extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['PenerimaModel']);
        isPetani();
    }

    public function index() {
        $data['title'] = 'Penerima Bantuan';
        $data['penerima'] = $this->PenerimaModel->getByPetani()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/petani/penerima/index', $data);
        $this->load->view('layouts/footer');
    }

    public function detail($id_penerima) {
        $data['title'] = 'Detail Penerima Bantuan';
        $data['penerima'] = $this->PenerimaModel->getById($id_penerima)->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/petani/penerima/detail', $data);
        $this->load->view('layouts/footer');
    }

    public function print($id_penerima) {
        $data['val'] = $this->PenerimaModel->getById($id_penerima)->row();
        $this->load->view('pages/petani/penerima/print', $data);
    }
}