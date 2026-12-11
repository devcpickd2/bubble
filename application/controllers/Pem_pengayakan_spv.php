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
class Pem_pengayakan_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_pengayakan_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'pem_pengayakan' => $this->pem_pengayakan_model->get_all(),
            'active_nav' => 'pem_pengayakan',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/pem_pengayakan_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->pem_pengayakan_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->pem_pengayakan_model->get_by_uuid($uuid);

            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(
                'supervisor' => $this->input->post('supervisor'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'modified_at' => date('Y-m-d H:i:s') // Update timestamp
            );

            // Isi QR Code dengan supervisor dan modified_at
            $supervisor = $data['supervisor'];
            $modified_at = $data['modified_at'];
            $qrContent = "Diverifikasi Secara Digital oleh Supervisor $supervisor di tanggal $modified_at";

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
            $update = $this->pem_pengayakan_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Pemeriksaan Pengayakan Berhasil Diverifikasi');
                redirect('pem_pengayakan_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Pemeriksaan Pengayakan');
                redirect('pem_pengayakan/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'pem_pengayakan' => $this->pem_pengayakan_model->get_all(),
            'active_nav' => 'pem_pengayakan_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->pem_pengayakan_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Pengayakan Berhasil Dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal Menghapus Pemeriksaan Pengayakan');
        }
        redirect('pem_pengayakan_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Pemeriksaan Pengayakan.xlsx'; // Path to your template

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

        // Starting row for the main data (A11 onwards)
        $startingRow = 10;
        $supervisorSet = false;
        $paraf_supervisorSet = false;
        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->pem_pengayakan_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });
            if ($data->paraf_supervisor === '✔') {
                $uuid = $data->uuid;
                $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

                if (file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode');
                    $drawing->setDescription('QRCode Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(50); // Atur tinggi barcode
                    $drawing->setCoordinates('L64'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('L64', 'QR code not found');
                }
            }
            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                if (!$supervisorSet || !empty($data->supervisor)) {
                    $sheet->setCellValue('L68', $data->supervisor ?? '');
                    $supervisorSet = true;
                }
                
               
                // Set date once, or replace if new data is provided

                // Fill the sheet with the main data starting at the current row
                $sheet->setCellValue('A' . $startingRow, $data->tanggal ?? '');
                $sheet->setCellValue('B' . $startingRow, $data->shift ?? '');
                $sheet->setCellValue('C' . $startingRow, $data->nama_barang ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->kode_produksi ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->exp_date ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->jumlah_barang ?? '');
                $sheet->setCellValue('G' . $startingRow, $data->screen_mess ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->kerikil ?? '');
                $sheet->setCellValue('I' . $startingRow, $data->benang ?? '');
                $sheet->setCellValue('L' . $startingRow, $data->kondisi_screen_ayakan ?? '');
                $sheet->setCellValue('J' . $startingRow, $data->paraf_qc ?? '');
                $sheet->setCellValue('K' . $startingRow, $data->paraf_produksi ?? '');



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

            $sheet->setCellValue('B58', $catatanString); // For concatenated catatan in cell B23
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan_Pengayakan_Multiple_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }

    
}
?>