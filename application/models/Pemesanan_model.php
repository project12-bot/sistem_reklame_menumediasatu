<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model {

    protected $table = 'pemesanan';
    protected $table_timeline = 'pemesanan_timeline';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        return $this->db->select('p.*, jr.nama as jenis_reklame, l.nama_lokasi, l.kecamatan')
            ->from($this->table . ' p')
            ->join('jenis_reklame jr', 'jr.id = p.jenis_reklame_id', 'left')
            ->join('lokasi l', 'l.id = p.lokasi_id', 'left')
            ->order_by('p.tgl_pesan', 'DESC')
            ->get()->result_array();
    }

    public function get_filtered($filter = []) {
        $this->db->select('p.*, jr.nama as jenis_reklame, l.nama_lokasi')
            ->from($this->table . ' p')
            ->join('jenis_reklame jr', 'jr.id = p.jenis_reklame_id', 'left')
            ->join('lokasi l', 'l.id = p.lokasi_id', 'left');

        if (!empty($filter['status']))
            $this->db->where('p.status', $filter['status']);

        if (!empty($filter['cari'])) {
            $k = '%' . $filter['cari'] . '%';
            $this->db->group_start()
                ->like('p.no_pesanan', $filter['cari'])
                ->or_like('p.nama_pelanggan', $filter['cari'])
                ->or_like('p.perusahaan', $filter['cari'])
                ->group_end();
        }

        if (!empty($filter['dari']))
            $this->db->where('DATE(p.tgl_pesan) >=', $filter['dari']);

        if (!empty($filter['sampai']))
            $this->db->where('DATE(p.tgl_pesan) <=', $filter['sampai']);

        return $this->db->order_by('p.tgl_pesan', 'DESC')->get()->result_array();
    }

    public function get_by_id($id) {
        return $this->db->select('p.*, jr.nama as jenis_reklame, l.nama_lokasi, l.latitude, l.longitude, l.kecamatan')
            ->from($this->table . ' p')
            ->join('jenis_reklame jr', 'jr.id = p.jenis_reklame_id', 'left')
            ->join('lokasi l', 'l.id = p.lokasi_id', 'left')
            ->where('p.id', $id)
            ->get()->row_array();
    }

    public function get_recent($limit = 10) {
        return $this->db->select('p.*, jr.nama as jenis_reklame, l.nama_lokasi')
            ->from($this->table . ' p')
            ->join('jenis_reklame jr', 'jr.id = p.jenis_reklame_id', 'left')
            ->join('lokasi l', 'l.id = p.lokasi_id', 'left')
            ->order_by('p.tgl_pesan', 'DESC')
            ->limit($limit)
            ->get()->result_array();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id)->update($this->table, $data);
    }

    public function update_status($id, $status, $catatan = '', $user_id = null) {
        $lean_map = [
            'approved' => 'design',
            'process'  => 'prod',
            'done'     => 'done',
            'rejected' => 'order',
        ];
        $lean_stage = $lean_map[$status] ?? null;

        $upd = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if($lean_stage) $upd['lean_stage'] = $lean_stage;
        $this->db->where('id', $id)->update($this->table, $upd);

        // Log timeline
        $this->db->insert($this->table_timeline, [
            'pemesanan_id' => $id,
            'status'       => $status,
            'catatan'      => $catatan,
            'user_id'      => $user_id,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    public function delete($id) {
        $this->db->where('id', $id)->delete($this->table);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    public function get_timeline($pemesanan_id) {
        return $this->db->select('t.*, u.nama as nama_user')
            ->from($this->table_timeline . ' t')
            ->join('users u', 'u.id = t.user_id', 'left')
            ->where('t.pemesanan_id', $pemesanan_id)
            ->order_by('t.created_at', 'ASC')
            ->get()->result_array();
    }

    public function get_monthly_stats($year) {
        return $this->db->select('MONTH(tgl_pesan) as bulan, COUNT(*) as total')
            ->from($this->table)
            ->where('YEAR(tgl_pesan)', $year)
            ->group_by('MONTH(tgl_pesan)')
            ->order_by('MONTH(tgl_pesan)', 'ASC')
            ->get()->result_array();
    }
}
