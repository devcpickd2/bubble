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

class Pem_sanitasi_spv extends CI_Controller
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
            'pem_sanitasi' => $this->pem_sanitasi_model->get_all(),
            'active_nav' => 'pem_sanitasi',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/pem_sanitasi_spv');
        $this->load->view('partials/footer');
    }

    public function edit($uuid)
    {
        $data['data'] = $this->pem_sanitasi_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->pem_sanitasi_model->get_by_uuid($uuid);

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
            $update = $this->pem_sanitasi_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Pemeriksaan Sanitasi Berhasil');
                redirect('pem_sanitasi_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Pemeriksaan Sanitasi');
                redirect('pem_sanitasi/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'pem_sanitasi' => $this->pem_sanitasi_model->get_all(),
            'active_nav' => 'pem_sanitasi_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->pem_sanitasi_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Sanitasi Berhasil Dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal Menghapus Data Pemeriksaan Sanitasi');
        }
        redirect('pem_sanitasi_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Pemeriksaan Sanitasi.xlsx'; // Path to your template

        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);

        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();

        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set
        $shiftArray = [];
        $dateSet = false;
        $namaSet = false;
        $produksiSet = false;
        $catatanString = ''; // Initialize catatan string to hold concatenated values

        // Array to store the data for sorting later
        $allData = [];

        // Starting row for the main data (A11 onwards)
        $startingRow = 11;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->pem_sanitasi_model->get_by_uuid($uuid);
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
                if (!$dateSet || !empty($data->tanggal)) {
                    if (!empty($data->tanggal)) {
                        // Ubah format jadi Hari + dd-mm-YYYY
                        $formattedDate = 'Hari / Tanggal : ' . date('l, d-m-Y', strtotime($data->tanggal));
                    } else {
                        $formattedDate = '';
                    }
                
                    $sheet->setCellValue('A6', $formattedDate);
                    $dateSet = true;
                }

                
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift;
                }
                // Fill the sheet with the main data starting at the current row

                $sheet->setCellValue('A' . $startingRow, $data->pukul ?? '');
                $sheet->setCellValue('B' . $startingRow, $data->std_handbasin ?? '');

                if (!empty($data->hand_basin)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->hand_basin); // Gunakan path hand_basin yang benar
                    $drawing->setCoordinates('C' . $startingRow); // Gunakan baris dinamis
                    $drawing->setWidth(100);
                    $drawing->setHeight(100);
                    $drawing->setWorksheet($sheet);
                }
                $sheet->setCellValue('D' . $startingRow, $data->keterangan ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->paraf_qc ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->paraf_produksi ?? '');

                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('A35', $namaString);
                }
                
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('E35', $supervisorString);
                }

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

            // After the loop, set the final unique shift values and concatenated catatan strings in the cells
            $sheet->setCellValue('D6', "Shift : " . implode(', ', $shiftArray)); // For unique shifts, joined by commas
            $sheet->setCellValue('A25', $catatanString); // For concatenated catatan in cell B23
            if ($data->paraf_qc === '✔') {
                $uuid = $data->uuid;
                
                // Fetch the QR Code path from the database
                $qrPath = !empty($data->qrcode_qc) ? FCPATH . $data->qrcode_qc : FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png';
            
                if (file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QR Code QC Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(50); // Set QR code height
                    $drawing->setCoordinates('A31'); // Place in cell A31
                    $drawing->setWorksheet($sheet);
                } else {
                    log_message('error', "QC QR Code not found for UUID: $uuid at path: $qrPath");
                    $sheet->setCellValue('A31', 'QR code not found');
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
                    $drawing->setHeight(50); // Atur tinggi barcode
                    $drawing->setCoordinates('E31'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('E31', 'QR code not found');
                }
            }
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan_Sanitasi_Multiple_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }

   

}
?>