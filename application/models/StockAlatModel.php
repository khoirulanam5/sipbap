<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class StockAlatModel extends CI_Model {

    // Nama tabel
    private $_table = 'tb_stock_alat';

    // membuat id_stock_alat uniq: STAOO1
    public function generateId() {
        $unik = 'STA';
        $kode = $this->db->query("SELECT MAX(id_stock_alat) LAST_NO FROM tb_stock_alat WHERE id_stock_alat LIKE '".$unik."%'")->row()->LAST_NO;
        $urutan = (int) substr($kode, 3, 3);
        $urutan++;
        $huruf = $unik;
        $kode = $huruf . sprintf("%03s", $urutan);
        return $kode;
    }

    // Menampilkan semua data ditabel stock alat
    public function getAll() {
        return $this->db->get($this->_table);
    }

    // untuk menyimpan data ke tabel stock alat
    public function save($data) {
        return $this->db->insert($this->_table, $data);
    }

    // untuk mengubah data ke tabel stock alat
    public function edit($id_stock_alat, $data) {
        $this->db->where('id_stock_alat', $id_stock_alat);
        return $this->db->update($this->_table, $data);
    }

    // untuk menghapus data pada tabel stock alat
    public function delete($id_stock_alat) {
        $this->db->where('id_stock_alat', $id_stock_alat);
        return $this->db->delete($this->_table);
    }

    public function updateStock($id_stock_alat, $sisa_stock) {
        $this->db->set('stock', $sisa_stock);
        $this->db->where('id_stock_alat', $id_stock_alat);
        return $this->db->update($this->_table);
    }
}