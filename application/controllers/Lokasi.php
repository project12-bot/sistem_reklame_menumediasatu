<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Lokasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Lokasi_model','Reklame_model']);
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','form']);
        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $data = [
            'title'       => 'Data Lokasi Pemasangan',
            'active'      => 'lokasi',
            'lokasi_list' => $this->Lokasi_model->get_all(),
            'is_admin'    => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('lokasi/index', $data);
    }

    public function peta() {
        $data = [
            'title'       => 'Peta Lokasi Reklame',
            'active'      => 'peta',
            'lokasi_list' => $this->Lokasi_model->get_all(),
            'is_admin'    => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('lokasi/peta', $data);
    }

    public function form($id = null) {
        $data = [
            'title'    => $id ? 'Edit Lokasi' : 'Tambah Lokasi',
            'active'   => 'lokasi',
            'edit'     => $id ? $this->Lokasi_model->get_by_id($id) : null,
            'is_admin' => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('lokasi/form', $data);
    }

    public function store() {
        $this->form_validation->set_rules('nama_lokasi','Nama Lokasi','required|trim');
        $this->form_validation->set_rules('latitude',   'Latitude',   'required|numeric');
        $this->form_validation->set_rules('longitude',  'Longitude',  'required|numeric');

        if($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ',''));
            redirect('lokasi/add');
        }

        $data = [
            'nama_lokasi'  => $this->input->post('nama_lokasi'),
            'kecamatan'    => $this->input->post('kecamatan'),
            'kotamadya'    => $this->input->post('kotamadya') ?: 'Jakarta',
            'latitude'     => $this->input->post('latitude'),
            'longitude'    => $this->input->post('longitude'),
            'jenis_reklame'=> $this->input->post('jenis_reklame'),
            'kapasitas'    => $this->input->post('kapasitas') ?: 1,
            'status'       => $this->input->post('status') ?: 'active',
            'keterangan'   => $this->input->post('keterangan'),
        ];

        $this->Lokasi_model->insert($data);
        $this->session->set_flashdata('success', 'Lokasi berhasil ditambahkan.');
        redirect('lokasi');
    }

    public function update($id) {
        $data = [
            'nama_lokasi'  => $this->input->post('nama_lokasi'),
            'kecamatan'    => $this->input->post('kecamatan'),
            'latitude'     => $this->input->post('latitude'),
            'longitude'    => $this->input->post('longitude'),
            'jenis_reklame'=> $this->input->post('jenis_reklame'),
            'kapasitas'    => $this->input->post('kapasitas'),
            'status'       => $this->input->post('status'),
            'keterangan'   => $this->input->post('keterangan'),
        ];
        $this->Lokasi_model->update($id, $data);
        $this->session->set_flashdata('success', 'Lokasi berhasil diperbarui.');
        redirect('lokasi');
    }

    public function hapus($id) {
        $this->Lokasi_model->delete($id);
        $this->session->set_flashdata('success', 'Lokasi berhasil dihapus.');
        redirect('lokasi');
    }
}
