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
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Peneraan_termo_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('peneraan_termo_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'peneraan_termo_spv' => $this->peneraan_termo_model->get_all(),
            'active_nav' => 'peneraan_termo_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/peneraan_termo_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->peneraan_termo_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/edit_spv', $data);
        $this->load->view('partials/footer');
    }


  public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->peneraan_termo_model->get_by_uuid($uuid);

            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(
                'diketahui_spv' => $this->input->post('diketahui_spv'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'modified_at' => date('Y-m-d H:i:s') // Update timestamp
            );

            // Isi QR Code dengan supervisor dan modified_at
            $diketahui_spv = $data['diketahui_spv'];
            $modified_at = $data['modified_at'];
            $qrContent = "Diverifikasi secara digital oleh Supervisor diketahui_spv di tanggal $modified_at";

            // Generate QR Code menggunakan Endroid
            $qrCode = QrCode::create($qrContent) // Data QR Code diisi sesuai kebutuhan
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->setSize(300)
                ->setMargin(10);

            // Tentukan path untuk menyimpan QR Code
            $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

            // Gunakan PngWriter untuk menulis QR Code ke file
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $result->saveToFile($qrPath);

            // Tambahkan path QR Code ke data yang akan diupdate
            $data['qrcode'] = 'uploads/qrcode/' . $uuid . '.png';

            // Proses update ke model
            $update = $this->peneraan_termo_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Peneraan Thermometer Berhasil');
                redirect('peneraan_termo_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Peneraan Thermometer');
                redirect('peneraan_termo/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'peneraan_termo_spv' => $this->peneraan_termo_model->get_all(),
            'active_nav' => 'peneraan_termo_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    
    public function hapus($uuid)
    {
        $delete = $this->peneraan_termo_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Peneraan Thermometer berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Peneraan Thermometer');
        }
        redirect('peneraan_termo_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Peneraan Termo.xlsx'; // Path to your template

        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);

        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();

        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set

        $catatanString = ''; // Initialize catatan string to hold concatenated values

        // Array to store the data for sorting later
        $allData = [];
        $dateSet = false;
        // Starting row for the main data (A11 onwards)
        $startingRow = 10;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->peneraan_termo_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }
            if (!$dateSet || !empty($data->tanggal)) {
                // Pastikan $data->tanggal dalam format Y-m-d
                $date = !empty($data->tanggal) ? DateTime::createFromFormat('Y-m-d', $data->tanggal) : null;
            
                if ($date) {
                    // Nama hari bahasa Inggris
                    $dayNameEn = $date->format('l'); // Monday, Tuesday, etc.
            
                    // Konversi ke bahasa Indonesia
                    $days = [
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu',
                        'Sunday' => 'Minggu'
                    ];
                    $dayName = $days[$dayNameEn];
            
                    $formattedDate = "Hari / Tanggal : $dayName, " . $date->format('d m Y'); // Senin, 19 08 2025
                } else {
                    $formattedDate = "Hari / Tanggal : ";
                }
            
                $sheet->setCellValue('B6', $formattedDate);
                $dateSet = true;
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                // Set date once, or replace if new data is provided

                // Fill the sheet with the main data starting at the current row
                $sheet->setCellValue('B' . $startingRow, $data->kode_termometer_area . " / " . $data->area ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->pukul ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->hasil_tera ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->tindakan_perbaikan ?? '');
                $sheet->setCellValue('G' . $startingRow, $data->nama ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->diketahui_spv ?? '');



                // Move to the next row for the main data
                $startingRow++;

                // Concatenate all catatan values into one string with a comma
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', '; // Add comma if catatanString already has content
                    }
                    $catatanString .= $data->catatan; // Append the catatan value
                }
            }


        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Peneraan_Thermometer_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }



}
?>