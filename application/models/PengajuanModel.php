<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class PengajuanModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_pengajuan';

    // membuat id_pengajuan uniq: PJN001
    public function generateId() {
        $unik = 'PJN';
        $kode = $this->db->query("SELECT MAX(id_pengajuan) LAST_NO FROM tb_pengajuan WHERE id_pengajuan LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    // Menampilkan semua data ditabel pengajuan
    public function getAll() {
        $this->db->select('tb_pengajuan.*, tb_petani.*, tb_stock_alat.*, tb_verifikasi.status, tb_user.nama');
        $this->db->from($this->_table);
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        $this->db->join('tb_verifikasi', 'tb_pengajuan.id_pengajuan = tb_verifikasi.id_pengajuan');
        $this->db->join('tb_user', 'tb_petani.id_user = tb_user.id_user');
        return $this->db->get();
    }

    // Menampilkan data pengajuan berdasarkan id_petani
    public function getByPetani() {
        $this->db->select('tb_pengajuan.*, tb_petani.*, tb_stock_alat.*, tb_verifikasi.status, tb_user.nama');
        $this->db->from($this->_table);
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        $this->db->join('tb_verifikasi', 'tb_pengajuan.id_pengajuan = tb_verifikasi.id_pengajuan');
        $this->db->join('tb_user', 'tb_petani.id_user = tb_user.id_user');
        $this->db->where('tb_petani.id_petani', $this->session->userdata('id_petani'));
        return $this->db->get();
    }

    // Menampilkan data pengajuan berdasarkan id_pengajuan
    public function getById($id_pengajuan) {
        $this->db->select('tb_pengajuan.*, tb_petani.*, tb_stock_alat.*, tb_verifikasi.status, tb_user.nama');
        $this->db->from($this->_table);
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        $this->db->join('tb_verifikasi', 'tb_pengajuan.id_pengajuan = tb_verifikasi.id_pengajuan');
        $this->db->join('tb_user', 'tb_petani.id_user = tb_user.id_user');
        $this->db->where('tb_pengajuan.id_pengajuan', $id_pengajuan);
        return $this->db->get();
    }

    // untuk menyimpan data ke tabel pengajuan
    public function save($data) {
        return $this->db->insert($this->_table, $data);
    }

    // untuk mengubah data ke tabel pengajuan
    public function edit($id_pengajuan, $data) {
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->update($this->_table, $data);
    }

    // untuk menghapus data pada tabel pengajuan
    public function delete($id_pengajuan) {
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->delete($this->_table);
    }
}