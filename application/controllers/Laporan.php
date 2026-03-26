<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Pemesanan_model','Lokasi_model']);
        $this->load->library('session');
        $this->load->helper(['url','date']);
        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $filter = [
            'dari'   => $this->input->get('dari')   ?: date('Y-m-01'),
            'sampai' => $this->input->get('sampai') ?: date('Y-m-d'),
            'status' => $this->input->get('status'),
        ];
        $data = [
            'title'   => 'Laporan & Statistik',
            'active'  => 'laporan',
            'laporan' => $this->Pemesanan_model->get_filtered($filter),
            'is_admin'=> $this->session->userdata('role') === 'admin',
        ];
        $this->load->view('laporan/index', $data);
    }

    public function export_excel() {
        $filter = [
            'dari'   => $this->input->get('dari')   ?: date('Y-m-01'),
            'sampai' => $this->input->get('sampai') ?: date('Y-m-d'),
        ];
        $rows = $this->Pemesanan_model->get_filtered($filter);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_reklame_'.date('Ymd').'.xls"');
        header('Cache-Control: max-age=0');

        echo '<table border="1">';
        echo '<tr style="background:#1a3c6e;color:#fff"><th>No. Pesanan</th><th>Pelanggan</th><th>Perusahaan</th><th>Jenis Reklame</th><th>Lebar</th><th>Tinggi</th><th>Luas</th><th>Durasi</th><th>Tgl Pesan</th><th>Tgl Mulai</th><th>Lokasi</th><th>Status</th><th>Tarif</th></tr>';
        foreach($rows as $r):
            echo '<tr>';
            echo '<td>'.$r['no_pesanan'].'</td>';
            echo '<td>'.$r['nama_pelanggan'].'</td>';
            echo '<td>'.($r['perusahaan']??'').'</td>';
            echo '<td>'.($r['jenis_reklame']??'').'</td>';
            echo '<td>'.$r['lebar'].'</td>';
            echo '<td>'.$r['tinggi'].'</td>';
            echo '<td>'.$r['luas'].'</td>';
            echo '<td>'.$r['durasi'].' '.$r['satuan_durasi'].'</td>';
            echo '<td>'.date('d/m/Y', strtotime($r['tgl_pesan'])).'</td>';
            echo '<td>'.date('d/m/Y', strtotime($r['tgl_mulai'])).'</td>';
            echo '<td>'.($r['nama_lokasi']??'').'</td>';
            echo '<td>'.$r['status'].'</td>';
            echo '<td>'.number_format($r['tarif_total']??0,0,',','.').'</td>';
            echo '</tr>';
        endforeach;
        echo '</table>';
        exit;
    }

    public function export_pdf() {
        // Memerlukan library DOMPDF atau TCPDF
        // Contoh implementasi dengan HTML print
        $filter = ['dari'=>$this->input->get('dari')??date('Y-m-01'), 'sampai'=>$this->input->get('sampai')??date('Y-m-d')];
        $data   = ['laporan'=>$this->Pemesanan_model->get_filtered($filter)];
        $this->load->view('laporan/pdf', $data);
    }
}
