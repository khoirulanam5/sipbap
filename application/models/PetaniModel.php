<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class PetaniModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_petani';

    // membuat id_petani uniq: PTNOO1
    public function generateId() {
        $unik = 'PTN';
        $kode = $this->db->query("SELECT MAX(id_petani) LAST_NO FROM tb_petani WHERE id_petani LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    // Menampilkan semua data ditabel petani
    public function getAll() {
        $this->db->select('tb_petani.*, tb_user.*');
        $this->db->from($this->_table);
        $this->db->join('tb_user', 'tb_user.id_user = tb_petani.id_user');
        return $this->db->get();
    }

    // untuk menyimpan data ke tabel petani
    public function save($petani) {
        return $this->db->insert($this->_table, $petani);
    }

    // untuk mengubah data ke tabel petani
    public function edit($id_user, $petani) {
        $this->db->where('id_user', $id_user);
        return $this->db->update($this->_table, $petani);
    }
}