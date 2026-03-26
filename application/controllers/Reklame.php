<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Reklame extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Reklame_model']);
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    /** Daftar semua jenis reklame */
    public function index() {
        $data = [
            'title'     => 'Master Reklame',
            'active'    => 'reklame',
            'reklame'   => $this->Reklame_model->get_all_jenis(),
            'is_admin'  => $this->session->userdata('role') === 'admin',
            'breadcrumb'=> [['label' => 'Master Reklame', 'active' => true]],
        ];
        $this->load->view('reklame/index', $data);
    }

    /** Form tambah / edit jenis reklame */
    public function form($id = null) {
        $data = [
            'title'     => $id ? 'Edit Jenis Reklame' : 'Tambah Jenis Reklame',
            'active'    => 'reklame',
            'edit'      => $id ? $this->Reklame_model->get_jenis_by_id($id) : null,
            'is_admin'  => $this->session->userdata('role') === 'admin',
            'breadcrumb'=> [
                ['label' => 'Master Reklame', 'url' => base_url('reklame')],
                ['label' => $id ? 'Edit' : 'Tambah', 'active' => true],
            ],
        ];
        $this->load->view('reklame/form', $data);
    }

    /** Simpan jenis reklame baru */
    public function store() {
        $this->form_validation->set_rules('nama',      'Nama Reklame', 'required|trim');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi',    'trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ''));
            redirect('reklame/add');
        }

        $data = [
            'nama'      => $this->input->post('nama'),
            'deskripsi' => $this->input->post('deskripsi'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];

        $this->Reklame_model->insert_jenis($data);
        $this->session->set_flashdata('success', 'Jenis reklame berhasil ditambahkan.');
        redirect('reklame');
    }

    /** Update jenis reklame */
    public function update($id) {
        $this->form_validation->set_rules('nama', 'Nama Reklame', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ''));
            redirect('reklame/edit/' . $id);
        }

        $data = [
            'nama'      => $this->input->post('nama'),
            'deskripsi' => $this->input->post('deskripsi'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];

        $this->Reklame_model->update_jenis($id, $data);
        $this->session->set_flashdata('success', 'Jenis reklame berhasil diperbarui.');
        redirect('reklame');
    }

    /** Hapus jenis reklame */
    public function hapus($id) {
        // Cek apakah masih digunakan di pemesanan
        $this->load->model('Pemesanan_model');
        $used = $this->db->where('jenis_reklame_id', $id)->count_all_results('pemesanan');
        if ($used > 0) {
            $this->session->set_flashdata('error', 'Tidak bisa dihapus, jenis reklame ini masih digunakan di ' . $used . ' pemesanan.');
            redirect('reklame');
        }
        $this->Reklame_model->delete_jenis($id);
        $this->session->set_flashdata('success', 'Jenis reklame berhasil dihapus.');
        redirect('reklame');
    }

    /** Toggle status aktif/nonaktif */
    public function toggle($id) {
        $item = $this->Reklame_model->get_jenis_by_id($id);
        if (!$item) { show_404(); return; }
        $this->Reklame_model->update_jenis($id, ['is_active' => $item['is_active'] ? 0 : 1]);
        $this->session->set_flashdata('success', 'Status reklame berhasil diubah.');
        redirect('reklame');
    }

    // ── TARIF ──────────────────────────────────────────────────

    /** Daftar tarif */
    public function tarif() {
        $data = [
            'title'        => 'Manajemen Tarif Reklame',
            'active'       => 'reklame',
            'tarif_list'   => $this->Reklame_model->get_all_tarif(),
            'jenis_list'   => $this->Reklame_model->get_jenis(),
            'is_admin'     => $this->session->userdata('role') === 'admin',
            'breadcrumb'   => [
                ['label' => 'Master Reklame', 'url' => base_url('reklame')],
                ['label' => 'Tarif', 'active' => true],
            ],
        ];
        $this->load->view('reklame/tarif', $data);
    }

    /** Simpan tarif baru */
    public function tarif_store() {
        $this->form_validation->set_rules('jenis_reklame_id', 'Jenis Reklame', 'required');
        $this->form_validation->set_rules('harga_per_m2',     'Harga per m²',  'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ''));
            redirect('tarif');
        }

        $data = [
            'jenis_reklame_id' => $this->input->post('jenis_reklame_id'),
            'harga_per_m2'     => $this->input->post('harga_per_m2'),
            'satuan'           => $this->input->post('satuan') ?: 'bulan',
            'berlaku_mulai'    => $this->input->post('berlaku_mulai') ?: date('Y-m-d'),
        ];

        $this->Reklame_model->insert_tarif($data);
        $this->session->set_flashdata('success', 'Tarif berhasil ditambahkan.');
        redirect('tarif');
    }

    /** Update tarif */
    public function tarif_update($id) {
        $data = [
            'harga_per_m2'  => $this->input->post('harga_per_m2'),
            'satuan'        => $this->input->post('satuan'),
            'berlaku_mulai' => $this->input->post('berlaku_mulai'),
        ];
        $this->Reklame_model->update_tarif($id, $data);
        $this->session->set_flashdata('success', 'Tarif berhasil diperbarui.');
        redirect('tarif');
    }

    /** Hapus tarif */
    public function tarif_hapus($id) {
        $this->Reklame_model->delete_tarif($id);
        $this->session->set_flashdata('success', 'Tarif berhasil dihapus.');
        redirect('tarif');
    }
}
