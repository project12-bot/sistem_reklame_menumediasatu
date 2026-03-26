<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Pemesanan_model','Lokasi_model','Reklame_model']);
        $this->load->library(['session']);
        // $this->load->helper(['url','form']);
        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $data = [
            'title'            => 'Dashboard',
            'active'           => 'dashboard',
            'is_admin'         => $this->session->userdata('role') === 'admin',
            'total_pemesanan'  => $this->Pemesanan_model->count_all(),
            'total_pending'    => $this->Pemesanan_model->count_by_status('pending'),
            'total_selesai'    => $this->Pemesanan_model->count_by_status('done'),
            'total_lokasi'     => $this->Lokasi_model->count_all(),
            'pesanan_terbaru'  => $this->Pemesanan_model->get_recent(10),
            'lokasi_map'       => $this->Lokasi_model->get_for_map(),
        ];
        $this->load->view('dashboard/index', $data);
    }
}
