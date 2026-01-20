<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class PenerimaModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_penerima';

    // membuat id_penerima uniq: PNM001
    public function generateId() {
        $unik = 'PNM';
        $kode = $this->db->query("SELECT MAX(id_penerima) LAST_NO FROM tb_penerima WHERE id_penerima LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    // Menampilkan semua data ditabel penerima
    public function getAll() {
        $this->db->select('tb_penerima.*, tb_verifikasi.*, tb_pengajuan.*, tb_stock_alat.*, tb_petani.*, user_penerima.nama AS nama_penerima, user_admin.nama AS nama_penetap');
        $this->db->from($this->_table);
        $this->db->join('tb_verifikasi', 'tb_penerima.id_verifikasi = tb_verifikasi.id_verifikasi');
        $this->db->join('tb_pengajuan', 'tb_verifikasi.id_pengajuan = tb_pengajuan.id_pengajuan');
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        // USER = PENERIMA (PETANI)
        $this->db->join('tb_user AS user_penerima', 'tb_petani.id_user = user_penerima.id_user');
        // USER = PENETAP (ADMIN DINAS)
        $this->db->join('tb_user AS user_admin', 'tb_penerima.id_user = user_admin.id_user');
        return $this->db->get();
    }

    // Menampilkan data penerima berdasarkan id_petani
    public function getByPetani() {
        $this->db->select('tb_penerima.*, tb_verifikasi.*, tb_pengajuan.*, tb_stock_alat.*, tb_petani.*, user_penerima.nama AS nama_penerima, user_admin.nama AS nama_penetap');
        $this->db->from($this->_table);
        $this->db->join('tb_verifikasi', 'tb_penerima.id_verifikasi = tb_verifikasi.id_verifikasi');
        $this->db->join('tb_pengajuan', 'tb_verifikasi.id_pengajuan = tb_pengajuan.id_pengajuan');
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        // USER = PENERIMA (PETANI)
        $this->db->join('tb_user AS user_penerima', 'tb_petani.id_user = user_penerima.id_user');
        // USER = PENETAP (ADMIN DINAS)
        $this->db->join('tb_user AS user_admin', 'tb_penerima.id_user = user_admin.id_user');
        $this->db->where('tb_petani.id_petani', $this->session->userdata('id_petani'));
        return $this->db->get();
    }

    // Menampilkan data penerima berdasarkan id_penerima
    public function getById($id_penerima) {
        $this->db->select('tb_penerima.*, tb_verifikasi.*, tb_pengajuan.*, tb_stock_alat.*, tb_petani.*, user_penerima.nama AS nama_penerima, user_admin.nama AS nama_penetap');
        $this->db->from($this->_table);
        $this->db->join('tb_verifikasi', 'tb_penerima.id_verifikasi = tb_verifikasi.id_verifikasi');
        $this->db->join('tb_pengajuan', 'tb_verifikasi.id_pengajuan = tb_pengajuan.id_pengajuan');
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        // USER = PENERIMA (PETANI)
        $this->db->join('tb_user AS user_penerima', 'tb_petani.id_user = user_penerima.id_user');
        // USER = PENETAP (ADMIN DINAS)
        $this->db->join('tb_user AS user_admin', 'tb_penerima.id_user = user_admin.id_user');
        $this->db->where('tb_penerima.id_penerima', $id_penerima);
        return $this->db->get();
    }

    // untuk menyimpan data ke tabel penerima
    public function save($data) {
        return $this->db->insert($this->_table, $data);
    }

    // untuk mengubah data ke tabel penerima
    public function edit($id_penerima, $data) {
        $this->db->where('id_penerima', $id_penerima);
        return $this->db->update($this->_table, $data);
    }

    // untuk menghapus data pada tabel penerima
    public function delete($id_penerima) {
        $this->db->where('id_penerima', $id_penerima);
        return $this->db->delete($this->_table);
    }
}