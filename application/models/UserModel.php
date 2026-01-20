<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_user';

    // membuat id_user uniq: USROO1
    public function generateId() {
        $unik = 'USR';
        $kode = $this->db->query("SELECT MAX(id_user) LAST_NO FROM tb_user WHERE id_user LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    // Menampilkan semua data ditabel user
    public function getAll() {
        return $this->db->get($this->_table);
    }

    // menampilkan data kecuali untuk role pemohon
    public function getWhere() {
        return $this->db->get_where($this->_table, ['role !=' => 'Petani/Kelompok Tani']);
    }

    // untuk menyimpan data ke tabel user
    public function save($data) {
        return $this->db->insert($this->_table, $data);
    }

    // untuk mengubah data ke tabel user
    public function edit($id_user, $data) {
        $this->db->where('id_user', $id_user);
        return $this->db->update($this->_table, $data);
    }

    // untuk menghapus data pada tabel user
    public function delete($id_user) {
        $this->db->where('id_user', $id_user);
        return $this->db->delete($this->_table);
    }
}