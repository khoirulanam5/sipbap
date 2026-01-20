<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['UserModel', 'PetaniModel']);
    }

    public function index() {
        $this->load->view('auth/home');
    }

    public function login() {
        $this->load->view('auth/login');
    }

    public function register() {
        $this->load->view('auth/register');
    }

    public function signIn() {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == false) {
            redirect('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $cek = $this->db->get_where("tb_user", ["username" => $username, "password" => $password])->row();

                if(!empty($cek)) {
                    $this->session->set_userdata([
                        'id_user' => $cek->id_user,
                        'nama' => $cek->nama,
                        'username' => $cek->username,
                        'password' => $cek->password,
                        'role' => $cek->role
                    ]);

                    $petani = $this->db->get_where("tb_petani",["id_user" => $cek->id_user])->row();

                    if($petani) {
                        $this->session->set_userdata([
                            'id_petani' => $petani->id_petani,
                            'nik' => $petani->nik,
                            'tgl_lahir' => $petani->tgl_lahir,
                            'no_telp' => $petani->no_telp,
                            'alamat' => $petani->alamat
                        ]);
                    }

                    if ($cek->role == 'Kepala Dinas') {
                        redirect('kepala/dashboard');
                    } else if ($cek->role == 'Admin Dinas') {
                        redirect('admin/dashboard');
                    } else {
                        redirect('petani/dashboard');
                    }
                } else {
                    $this->session->set_flashdata("message","<script> Swal.fire({title:'Gagal', text:'username / password salah', icon:'error'})</script>");
                    redirect('auth/login');
                }
        }   
    }

    public function signUp() {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('nik', 'NIK', 'required|is_unique[tb_petani.nik]|max_length[16]|numeric');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('no_telp', 'No HP', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata("message","<script> Swal.fire({title:'Maaf', text:'Username atau NIK sudah digunakan', icon:'warning'})</script>");
            redirect('auth/register');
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

            $this->session->set_flashdata("message","<script> Swal.fire({title:'Berhasil', text:'Registrasi berhasil, silahkan login', icon:'success'})</script>");
            redirect('auth/login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}