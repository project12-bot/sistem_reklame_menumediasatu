<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Reklame_model extends CI_Model {

    protected $table_jenis  = 'jenis_reklame';
    protected $table_tarif  = 'tarif_reklame';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ── JENIS REKLAME ────────────────────────────────────────

    public function get_all_jenis() {
        return $this->db
            ->select('jr.*, COUNT(p.id) as total_pemesanan')
            ->from($this->table_jenis . ' jr')
            ->join('pemesanan p', 'p.jenis_reklame_id = jr.id', 'left')
            ->group_by('jr.id')
            ->order_by('jr.nama', 'ASC')
            ->get()->result_array();
    }

    public function get_jenis() {
        return $this->db
            ->where('is_active', 1)
            ->order_by('nama', 'ASC')
            ->get($this->table_jenis)
            ->result_array();
    }

    public function get_jenis_by_id($id) {
        return $this->db
            ->where('id', $id)
            ->get($this->table_jenis)
            ->row_array();
    }

    public function insert_jenis($data) {
        $this->db->insert($this->table_jenis, $data);
        return $this->db->insert_id();
    }

    public function update_jenis($id, $data) {
        $this->db->where('id', $id)->update($this->table_jenis, $data);
    }

    public function delete_jenis($id) {
        $this->db->where('id', $id)->delete($this->table_jenis);
    }

    // ── TARIF ────────────────────────────────────────────────

    public function get_all_tarif() {
        return $this->db
            ->select('tr.*, jr.nama as nama_jenis')
            ->from($this->table_tarif . ' tr')
            ->join($this->table_jenis . ' jr', 'jr.id = tr.jenis_reklame_id', 'left')
            ->order_by('jr.nama', 'ASC')
            ->get()->result_array();
    }

    public function get_tarif_by_id($id) {
        return $this->db->where('id', $id)->get($this->table_tarif)->row_array();
    }

    public function get_tarif($jenis_id, $luas) {
        $tarif = $this->db
            ->where('jenis_reklame_id', $jenis_id)
            ->order_by('berlaku_mulai', 'DESC')
            ->limit(1)
            ->get($this->table_tarif)
            ->row_array();
        if (!$tarif) return 0;
        return $tarif['harga_per_m2'] * $luas;
    }

    public function insert_tarif($data) {
        $this->db->insert($this->table_tarif, $data);
        return $this->db->insert_id();
    }

    public function update_tarif($id, $data) {
        $this->db->where('id', $id)->update($this->table_tarif, $data);
    }

    public function delete_tarif($id) {
        $this->db->where('id', $id)->delete($this->table_tarif);
    }
}
