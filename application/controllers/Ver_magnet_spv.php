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

class Ver_magnet_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ver_magnet_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'ver_magnet_spv' => $this->ver_magnet_model->get_all(),
            'active_nav' => 'ver_magnet_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/ver_magnet_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->ver_magnet_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->ver_magnet_model->get_by_uuid($uuid);

            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(
                'supervisor' => $this->input->post('supervisor'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'modified_at' => date('Y-m-d H:i:s') // Update timestamp
            );

            // Isi QR Code dengan supervisor dan modified_at
            $supervisor = $data['supervisor'];
            $modified_at = $data['modified_at'];
            $qrContent = "Diverifikasi secara digital oleh Supervisor $supervisor di tanggal $modified_at";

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
            $update = $this->ver_magnet_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Magnet Trap Berhasil');
                redirect('ver_magnet_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Magnet Trap');
                redirect('ver_magnet/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'ver_magnet' => $this->ver_magnet_model->get_all(),
            'active_nav' => 'ver_magnet_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->ver_magnet_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Verifikasi Magnet Trap berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Verifikasi Magnet Trap');
        }
        redirect('ver_magnet_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Verifikasi Magnet Trap.xlsx'; // Path to your template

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

        $startingRow = 10;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->ver_magnet_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                // Set date once, or replace if new data is provided
                $formattedDate = '';
                if (!empty($data->tanggal)) {
                    $date = DateTime::createFromFormat('Y-m-d', $data->tanggal);
                    $formattedDate = $date ? $date->format('d-m-Y') : $data->tanggal;
                }
                
                $sheet->setCellValue('A' . $startingRow, $formattedDate);
                $sheet->setCellValue('B' . $startingRow, $data->shift ?? '');
                $sheet->setCellValue('C' . $startingRow, $data->nama_produk . " / " . $data->kode_produksi ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->produksi ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->jumlah_temuan ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->keterangan ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->paraf_qc ?? '');
                $sheet->setCellValue('I' . $startingRow, $data->paraf_produksi ?? '');
                // Move to the next row for the main data
                $startingRow++;

                // Concatenate all catatan values into one string with a comma
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', '; // Add comma if catatanString already has content
                    }
                    $catatanString .= $data->catatan; // Append the catatan value
                }

                $sheet->setCellValue('B60', $catatanString);
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('H70', $supervisorString);
                }
            }

            if ($data->paraf_supervisor === '✔') {
                $uuid = $data->uuid;
                $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

                if (file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode');
                    $drawing->setDescription('QRCode Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(80); // Atur tinggi barcode
                    $drawing->setCoordinates('H65'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('H65', 'QR code not found');
                }
            }
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Verifikasi Magnet Trap_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }


}
?>