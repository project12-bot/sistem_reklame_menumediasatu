<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Lokasi_model extends CI_Model {
    protected $table = 'lokasi';

    public function __construct() { parent::__construct(); $this->load->database(); }

    public function get_all() {
        return $this->db->order_by('nama_lokasi')->get($this->table)->result_array();
    }

    public function get_available() {
        return $this->db->where('status', 'active')->order_by('nama_lokasi')->get($this->table)->result_array();
    }

    public function get_for_map() {
        return $this->db->select('id, nama_lokasi, latitude, longitude, status, jenis_reklame, kecamatan')
            ->get($this->table)->result_array();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id)->delete($this->table);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }
}
