<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petani extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['UserModel', 'PetaniModel']);
        isAdmin();
    }

    public function index() {
        $data['title'] = 'Data Petani';
        $data['petani'] = $this->PetaniModel->getAll()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/petani/index', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('nik', 'NIK', 'required|is_unique[tb_petani.nik]|max_length[16]|numeric');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('no_telp', 'No HP', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Username atau NIK sudah digunakan', icon:'warning'})</script>");
            redirect('admin/petani');
        } else {
            $data = [
                'id_user' => $this->UserModel->generateId(),
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'role' => 'Petani/Kelompok Tani'
            ];
            $this->UserModel->save($data);
            $id_user = $data['id_user'];

            $petani = [
                'id_petani' => $this->PetaniModel->generateId(),
                'id_user' => $id_user,
                'nik' => $this->input->post('nik'),
                'tgl_lahir' => $this->input->post('tgl_lahir'),
                'no_telp' => $this->input->post('no_telp'),
                'alamat' => $this->input->post('alamat')
            ];
            $this->PetaniModel->save($petani);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil ditambahkan', icon:'success'})</script>");
            redirect('admin/petani');
        }
    }

    public function edit($id_user) {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric|max_length[16]');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('no_telp', 'No HP', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message", "<script>Swal.fire({title:'Maaf', text:'Periksa kembali inputan anda', icon:'warning'})</script>");
            redirect('admin/petani');
        } else {
            $data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username')
            ];
            if(!empty($this->input->post('password'))) {
                $data['password'] = $this->input->post('password');
            }
            $this->UserModel->edit($id_user, $data);

            $petani = [
                'nik' => $this->input->post('nik'),
                'tgl_lahir' => $this->input->post('tgl_lahir'),
                'no_telp' => $this->input->post('no_telp'),
                'alamat' => $this->input->post('alamat')
            ];
            $this->PetaniModel->edit($id_user, $petani);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil diubah', icon:'success'})</script>");
            redirect('admin/petani');
        }
    }

    public function delete($id_user) {
        $this->UserModel->delete($id_user);
        $this->session->set_flashdata("message", "<script>Swal.fire({title:'Berhasil', text:'Data berhasil dihapus', icon:'success'})</script>");
        redirect('admin/petani');
    }  
}