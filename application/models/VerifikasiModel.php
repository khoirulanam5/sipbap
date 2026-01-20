<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class VerifikasiModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_verifikasi';

    // membuat id_verifikasi uniq: VRFOO1
    public function generateId() {
        $unik = 'VRF';
        $kode = $this->db->query("SELECT MAX(id_verifikasi) LAST_NO FROM tb_verifikasi WHERE id_verifikasi LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    public function getByStatus() {
        // 1. Ambil id_verifikasi yang sudah masuk tabel penerima
        $used = $this->db->select('id_verifikasi')->get('tb_penerima')->result_array();
        $used_ids = array_column($used, 'id_verifikasi');

        // 2. Ambil data pengajuan yang statusnya = 3 (Disetujui)
        $this->db->select('tb_verifikasi.*, tb_pengajuan.*, tb_stock_alat.*, tb_user.nama');
        $this->db->from($this->_table);
        $this->db->join('tb_pengajuan', 'tb_verifikasi.id_pengajuan = tb_pengajuan.id_pengajuan');
        $this->db->join('tb_stock_alat', 'tb_pengajuan.id_stock_alat = tb_stock_alat.id_stock_alat');
        $this->db->join('tb_petani', 'tb_pengajuan.id_petani = tb_petani.id_petani');
        $this->db->join('tb_user', 'tb_petani.id_user = tb_user.id_user');

        // filter status verifikasi
        $this->db->where('tb_verifikasi.status', '3');

        // 3. Kecualikan yang sudah jadi penerima
        if (!empty($used_ids)) {
            $this->db->where_not_in('tb_verifikasi.id_verifikasi', $used_ids);
        }
        return $this->db->get();
    }

    // untuk menyimpan data ke tabel verifikasi
    public function save($verifikasi) {
        return $this->db->insert($this->_table, $verifikasi);
    }

    // untuk menghapus data pada tabel verifikasi
    public function delete($id_pengajuan) {
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->delete($this->_table);
    }

    public function verifikasiAdmin($id_pengajuan) {
        $this->db->set('status', '2');
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->update($this->_table);
    }

    public function verifikasiKepala($id_pengajuan) {
        $this->db->set('status', '3');
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->update($this->_table);
    }

    public function tolak($id_pengajuan) {
        $this->db->set('status', '0');
        $this->db->where('id_pengajuan', $id_pengajuan);
        return $this->db->update($this->_table);
    }
}