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
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Mpdf\Mpdf;
class Ver_crispy_bubble_produksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ver_crispy_bubble_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'ver_crispy_bubble' => $this->ver_crispy_bubble_model->get_all(),
            'active_nav' => 'ver_crispy_bubble_produksi',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/ver_crispy_bubble_produksi');
        $this->load->view('partials/footer');
    }

    public function paraf_produksi($uuid)
    {
        $data['data'] = $this->ver_crispy_bubble_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/paraf_produksi', $data);
        $this->load->view('partials/footer');
    }
    public function update_paraf_produksi()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $uuid = $this->input->post('uuid');
            $existing_data = $this->ver_crispy_bubble_model->get_by_uuid($uuid);

            // Ambil nama dari session
            $nama_produksi = $this->session->userdata('nama');

            // Siapkan data untuk diupdate
            $data = array(
                'produksi' => $nama_produksi, // ✅ Simpan nama produksi
                'paraf_produksi' => $this->input->post('paraf_produksi'),
                'modified_at' => date('Y-m-d H:i:s')
            );

            // Isi QR Code dengan supervisor dan modified_at
            $modified_at = $data['modified_at'];
            $qrContent = "Disahkan secara digital oleh $nama_produksi di tanggal $modified_at";

            // Generate QR Code menggunakan Endroid
            $qrCode = QrCode::create($qrContent)
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->setSize(300)
                ->setMargin(10);

            // Tentukan folder dan path untuk menyimpan QR Code
            $qrFolder = FCPATH . 'uploads/qrcode_produksi/';
            if (!is_dir($qrFolder)) {
                mkdir($qrFolder, 0777, true); // Buat folder jika belum ada
            }

            $qrPath = $qrFolder . $uuid . '.png'; // Simpan khusus untuk produksi

            // Gunakan PngWriter untuk menulis QR Code ke file
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $result->saveToFile($qrPath);

            // Tambahkan path QR Code ke data yang akan diupdate
            $data['qrcode_produksi'] = 'uploads/qrcode_produksi/' . $uuid . '.png';

            // Logging untuk debug
            if (file_exists($qrPath)) {
                log_message('debug', "QR Code Produksi berhasil disimpan: " . $qrPath);
            } else {
                log_message('error', "Gagal menyimpan QR Code Produksi: " . $qrPath);
            }

            // Proses update ke model
            $update = $this->ver_crispy_bubble_model->update($uuid, $data);

            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data ver_crispy_bubble berhasil diupdate dan QR Code dibuat');
                redirect('ver_crispy_bubble_produksi');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal mengupdate data ver_crispy_bubble');
                redirect('ver_crispy_bubble/paraf_produksi/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'ver_crispy_bubble' => $this->ver_crispy_bubble_model->get_all(),
            'active_nav' => 'ver_crispy_bubble',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/paraf_produksi', $data);
        $this->load->view('partials/footer');
    }


}
?>