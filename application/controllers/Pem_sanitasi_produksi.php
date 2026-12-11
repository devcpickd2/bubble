<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Mpdf\Mpdf;

class Pem_sanitasi_produksi extends CI_Controller
{ 

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_sanitasi_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'pem_sanitasi_produksi' => $this->pem_sanitasi_model->get_all(),
            'active_nav' => 'pem_sanitasi_produksi',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/pem_sanitasi_produksi');
        $this->load->view('partials/footer');
    }

   
    public function paraf_produksi($uuid)
    {
        $data['data'] = $this->pem_sanitasi_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/paraf_produksi', $data);
        $this->load->view('partials/footer');
    }
    public function update_paraf_produksi()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->pem_sanitasi_model->get_by_uuid($uuid); // Ambil data lama untuk gambar
            $produksi = $this->session->userdata('nama');
            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(        
                'produksi' => $produksi, // ✅ Tambahkan key 'nama' ke dalam array
                'paraf_produksi' => $this->input->post('paraf_produksi'),  
            );
            // Proses update ke model
            $update = $this->pem_sanitasi_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data pem_sanitasi berhasil diupdate');
                redirect('pem_sanitasi_produksi');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal mengupdate data pem_sanitasi');
                redirect('pem_sanitasi/paraf_produksi/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'pem_sanitasi_produksi' => $this->pem_sanitasi_model->get_all(),
            'active_nav' => 'pem_sanitasi_produksi',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/paraf_produksi', $data);
        $this->load->view('partials/footer');
    }

}
?>