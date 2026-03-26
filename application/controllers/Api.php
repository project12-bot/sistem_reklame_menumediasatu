<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Lokasi_model','Reklame_model','Pemesanan_model']);
        $this->load->library('session');
        $this->output->set_content_type('application/json');
    }

    /** GET semua lokasi untuk peta */
    public function lokasi_map() {
        $data = $this->Lokasi_model->get_for_map();
        echo json_encode(['status'=>'ok','data'=>$data]);
    }

    /** POST: hitung estimasi tarif */
    public function hitung_tarif() {
        $jenis_id = $this->input->post('jenis_reklame_id');
        $lebar    = (float)$this->input->post('lebar');
        $tinggi   = (float)$this->input->post('tinggi');
        $durasi   = (int)$this->input->post('durasi');
        $satuan   = $this->input->post('satuan_durasi');
        $jumlah   = (int)$this->input->post('jumlah') ?: 1;

        $luas  = $lebar * $tinggi;
        $tarif = $this->Reklame_model->get_tarif($jenis_id, $luas);

        // Kalkulasi berdasar satuan
        $multiplier = 1;
        if($satuan === 'hari')  $multiplier = round($durasi / 30, 2);
        elseif($satuan === 'tahun') $multiplier = $durasi * 12;
        else $multiplier = $durasi; // bulan

        $total = $tarif * $multiplier * $jumlah;

        echo json_encode([
            'status'   => 'ok',
            'luas'     => $luas,
            'tarif_m2' => $tarif,
            'total'    => $total,
            'formatted'=> 'Rp ' . number_format($total, 0, ',', '.'),
        ]);
    }

    /** POST: update lean stage via drag-drop kanban */
    public function update_lean_stage() {
        if(!$this->session->userdata('logged_in')) {
            echo json_encode(['status'=>'error','message'=>'Unauthorized']); return;
        }
        $id    = (int)$this->input->post('id');
        $stage = $this->input->post('stage');
        $allowed = ['order','design','prod','qc','install','done'];
        if(!in_array($stage, $allowed)) {
            echo json_encode(['status'=>'error','message'=>'Invalid stage']); return;
        }
        $this->Pemesanan_model->update($id, [
            'lean_stage' => $stage,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        echo json_encode(['status'=>'ok','message'=>'Stage updated']);
    }

    /** GET: statistik dashboard */
    public function dashboard_stats() {
        echo json_encode([
            'status'          => 'ok',
            'total_pemesanan' => $this->Pemesanan_model->count_all(),
            'pending'         => $this->Pemesanan_model->count_by_status('pending'),
            'done'            => $this->Pemesanan_model->count_by_status('done'),
            'total_lokasi'    => $this->Lokasi_model->count_all(),
        ]);
    }
}
