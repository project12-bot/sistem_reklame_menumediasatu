<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Pemesanan_model','Lokasi_model','Reklame_model']);
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','form']);
        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    /** Daftar semua pemesanan */
    public function index() {
        $filter = [
            'status' => $this->input->get('status'),
            'cari'   => $this->input->get('cari'),
            'dari'   => $this->input->get('dari'),
            'sampai' => $this->input->get('sampai'),
        ];
        $data = [
            'title'     => 'Daftar Pemesanan',
            'active'    => 'pemesanan',
            'pemesanan' => $this->Pemesanan_model->get_filtered($filter),
            'is_admin'  => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('pemesanan/index', $data);
    }

    /** Form tambah pesanan */
    public function form($id = null) {
        $data = [
            'title'       => $id ? 'Edit Pesanan' : 'Pendaftaran Pesanan Baru',
            'active'      => 'pemesanan-form',
            'jenis_reklame' => $this->Reklame_model->get_jenis(),
            'lokasi_list'   => $this->Lokasi_model->get_available(),
            'edit'          => $id ? $this->Pemesanan_model->get_by_id($id) : null,
            'is_admin'      => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('pemesanan/form', $data);
    }

    /** Simpan pesanan baru */
    public function store() {
        $this->form_validation->set_rules('nama_pelanggan', 'Nama Pelanggan', 'required|trim');
        $this->form_validation->set_rules('nik',            'NIK',            'required|trim|min_length[16]|max_length[16]');
        $this->form_validation->set_rules('telepon',        'Telepon',        'required|trim');
        $this->form_validation->set_rules('jenis_reklame_id','Jenis Reklame', 'required');
        $this->form_validation->set_rules('nama_reklame',   'Nama Reklame',   'required|trim');
        $this->form_validation->set_rules('lebar',          'Lebar',          'required|numeric');
        $this->form_validation->set_rules('tinggi',         'Tinggi',         'required|numeric');
        $this->form_validation->set_rules('durasi',         'Durasi',         'required|numeric');
        $this->form_validation->set_rules('tgl_mulai',      'Tanggal Mulai',  'required');

        if($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ',''));
            redirect('pemesanan/form');
        }

        $no_pesanan = 'PO-' . date('Y') . '-' . str_pad($this->Pemesanan_model->count_all()+1, 3, '0', STR_PAD_LEFT);

        $insert = [
            'no_pesanan'     => $no_pesanan,
            'user_id'        => $this->session->userdata('user_id'),
            'nama_pelanggan' => $this->input->post('nama_pelanggan'),
            'perusahaan'     => $this->input->post('perusahaan'),
            'nik'            => $this->input->post('nik'),
            'telepon'        => $this->input->post('telepon'),
            'email'          => $this->input->post('email'),
            'npwp'           => $this->input->post('npwp'),
            'alamat'         => $this->input->post('alamat'),
            'jenis_reklame_id' => $this->input->post('jenis_reklame_id'),
            'nama_reklame'   => $this->input->post('nama_reklame'),
            'lebar'          => $this->input->post('lebar'),
            'tinggi'         => $this->input->post('tinggi'),
            'luas'           => $this->input->post('lebar') * $this->input->post('tinggi'),
            'jumlah'         => $this->input->post('jumlah') ?: 1,
            'durasi'         => $this->input->post('durasi'),
            'satuan_durasi'  => $this->input->post('satuan_durasi'),
            'tgl_mulai'      => $this->input->post('tgl_mulai'),
            'material'       => $this->input->post('material'),
            'keterangan'     => $this->input->post('keterangan'),
            'lokasi_id'      => $this->input->post('lokasi_id'),
            'custom_lat'     => $this->input->post('custom_lat'),
            'custom_lng'     => $this->input->post('custom_lng'),
            'alamat_pasang'  => $this->input->post('alamat_pasang'),
            'ket_lokasi'     => $this->input->post('ket_lokasi'),
            'status'         => 'pending',
            'lean_stage'     => 'order',
            'tgl_pesan'      => date('Y-m-d H:i:s'),
            'created_by'     => $this->session->userdata('user_id'),
        ];

        $this->Pemesanan_model->insert($insert);
        $this->session->set_flashdata('success', "Pesanan {$no_pesanan} berhasil didaftarkan!");
        redirect('pemesanan');
    }

    /** Detail pesanan */
    public function detail($id) {
        $pesanan = $this->Pemesanan_model->get_by_id($id);
        if(!$pesanan) { show_404(); return; }
        $data = [
            'title'    => 'Detail Pesanan ' . $pesanan['no_pesanan'],
            'active'   => 'pemesanan',
            'pesanan'  => $pesanan,
            'timeline' => $this->Pemesanan_model->get_timeline($id),
            'is_admin' => $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('pemesanan/detail', $data);
    }

    /** Update status (admin) */
    public function update_status($id) {
        $status = $this->input->post('status');
        $catatan = $this->input->post('catatan');
        $allowed = ['pending','approved','process','done','rejected'];
        if(!in_array($status, $allowed)) { show_error('Status tidak valid'); return; }

        $this->Pemesanan_model->update_status($id, $status, $catatan, $this->session->userdata('user_id'));
        $this->session->set_flashdata('success', 'Status pesanan berhasil diperbarui.');
        redirect('pemesanan/detail/'.$id);
    }

    /** Edit pesanan */
    public function edit($id) { $this->form($id); }

    /** Hapus */
    public function hapus($id) {
        $this->Pemesanan_model->delete($id);
        $this->session->set_flashdata('success', 'Pesanan berhasil dihapus.');
        redirect('pemesanan');
    }

    /** Export Excel (simple CSV) */
    public function export() {
        $filter = [
            'status' => $this->input->get('status'),
            'cari'   => $this->input->get('cari'),
            'dari'   => $this->input->get('dari'),
            'sampai' => $this->input->get('sampai'),
        ];
        $data = $this->Pemesanan_model->get_filtered($filter);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="pemesanan_reklame_'.date('Ymd').'.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['No. Pesanan','Pelanggan','Perusahaan','Jenis Reklame','Ukuran','Lokasi','Tgl Pesan','Tgl Mulai','Durasi','Status']);
        foreach($data as $row) {
            fputcsv($output, [
                $row['no_pesanan'], $row['nama_pelanggan'], $row['perusahaan'] ?? '',
                $row['jenis_reklame'], $row['lebar'].'x'.$row['tinggi'].'m',
                $row['nama_lokasi'] ?? '', $row['tgl_pesan'], $row['tgl_mulai'],
                $row['durasi'].' '.$row['satuan_durasi'], $row['status']
            ]);
        }
        fclose($output);
        exit;
    }
}
