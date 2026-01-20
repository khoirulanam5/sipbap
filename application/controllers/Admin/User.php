<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['UserModel']);
        isAdmin();
    }

    public function index() {
        $data['title'] = 'Data User';
        $data['user'] = $this->UserModel->getWhere()->result();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/admin/user/index', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->form_validation->set_rules('nama', 'Nama Pengguna', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Username Sudah Digunakan', icon:'warning'})</script>");
            redirect('admin/user');
        } else {
            $data = [
                'id_user' => $this->UserModel->generateId(),
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'role' => $this->input->post('role')
            ];
            $this->UserModel->save($data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil ditambahkan', icon:'success'})</script>");
            redirect('admin/user');
        }
    }

    public function edit($id_user) {
        $this->form_validation->set_rules('nama', 'Nama Pengguna', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Kesalahan input', icon:'warning'})</script>");
            redirect('admin/user');
        } else {
            $data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'role' => $this->input->post('role')
            ];
            if(!empty($this->input->post('password'))) {
                $data['password'] = $this->input->post('password');
            }
            $this->UserModel->edit($id_user, $data);

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Data berhasil diubah', icon:'success'})</script>");
            redirect('admin/user');
        }
    }

    public function delete($id_user) {
        $this->UserModel->delete($id_user);
        $this->session->set_flashdata("message", "<script>Swal.fire({title:'Berhasil', text:'Data berhasil dihapus', icon:'success'})</script>");
        redirect('admin/user');
    }  
}