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
class Data_release_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('data_release_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'data_release_spv' => $this->data_release_model->get_all(),
            'active_nav' => 'data_release_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('data_release/data_release_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->data_release_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('data_release/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->data_release_model->get_by_uuid($uuid);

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
            $update = $this->data_release_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Data Release Packing Berhasil');
                redirect('data_release_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Data Release Packing');
                redirect('data_release/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'data_release' => $this->data_release_model->get_all(),
            'active_nav' => 'data_release_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->data_release_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Data Release Packing berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Data Release Packing');
        }
        redirect('data_release_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Data Release Packing.xlsx'; // Path to your template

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

        $startingRow = 8;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->data_release_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }
            if (!$dateSet || !empty($data->tanggal)) {
                $formattedDate = '';
                if (!empty($data->tanggal)) {
                    // ambil timestamp
                    $ts = strtotime($data->tanggal);
            
                    // nama hari bahasa Inggris
                    $dayEn = date('l', $ts);
            
                    // mapping ke bahasa Indonesia
                    $days = [
                        'Sunday'    => 'Minggu',
                        'Monday'    => 'Senin',
                        'Tuesday'   => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday'  => 'Kamis',
                        'Friday'    => 'Jumat',
                        'Saturday'  => 'Sabtu'
                    ];
            
                    $dayId = $days[$dayEn];
                    $formattedDate = $dayId . ', ' . date('d m Y', $ts);
                }
            
                $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $formattedDate);
                $dateSet = true;
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });
  
            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                // Set date once, or replace if new data is provided
             
                $sheet->setCellValue('B' . $startingRow, $data->nama_produk ?? '');
                $sheet->setCellValue('C' . $startingRow, $data->kode_produksi ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->best_before ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->jumlah ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->keterangan ?? '');

                // Move to the next row for the main data
                $startingRow++;

                // Concatenate all catatan values into one string with a comma
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', '; // Add comma if catatanString already has content
                    }
                    $catatanString .= $data->catatan; // Append the catatan value
                }
                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('A40', $namaString);
                }

                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('E40', $supervisorString);
                }
            }

            // After the loop, set the final unique shift values and concatenated catatan strings in the cells
            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');

                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(80);
                    $drawing->setWidth(80); // Ensure correct aspect ratio
                    $drawing->setCoordinates('A35');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('A35', 'QR code not found');
                    log_message('error', "QR Code QC not found for UUID: " . ($uuid ?? 'Unknown UUID'));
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
                    $drawing->setCoordinates('E35'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('E5', 'QR code not found');
                }
            }
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Data Release Packing_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }

    
}
?>