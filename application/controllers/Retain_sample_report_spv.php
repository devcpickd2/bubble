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

class Retain_sample_report_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('retain_sample_report_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'retain_sample_report_spv' => $this->retain_sample_report_model->get_all(),
            'active_nav' => 'retain_sample_report_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/retain_sample_report_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->retain_sample_report_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->retain_sample_report_model->get_by_uuid($uuid);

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
            $qrCode = QrCode::create($qrContent) 
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->setSize(300)
                ->setMargin(10);

            $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $result->saveToFile($qrPath);
            $data['qrcode'] = 'uploads/qrcode/' . $uuid . '.png';
            $update = $this->retain_sample_report_model->update($uuid, $data);
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Retain Sample Report Berhasil');
                redirect('retain_sample_report_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Data Retain Sample Report');
                redirect('retain_sample_report/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'retain_sample_report' => $this->retain_sample_report_model->get_all(),
            'active_nav' => 'retain_sample_report_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->retain_sample_report_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Data Retain Sample Report berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Data Retain Sample Report');
        }
        redirect('retain_sample_report_spv');
    }

    public function print_multiple_excel()
    {
        $selected_uuids = $this->input->get('uuids');
        $selected_uuids = explode(',', $selected_uuids);

        $filePath = FCPATH . 'assets/excel/Retain Sample Report.xlsx'; 

        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);

        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        $noteString = ''; 
        $allData = [];
        $dateSet = false;
        $sampleSet = false;
        $collection_dateSet = false;
        $drySet = false;
        $otherSet = false;
        // Starting row for the main data (A11 onwards)
        $startingRow = 14;
        $noteString = '';

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->retain_sample_report_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }
            if (!$sampleSet || !empty($data->sample_type)) {
                $sheet->setCellValue('D7',  ($data->sample_type ?? ''));
                $sampleSet = true;
            }
            if (!$collection_dateSet || !empty($data->collection_date)) {
                $formattedDate = !empty($data->collection_date) 
                    ? date('d-m-Y', strtotime($data->collection_date)) 
                    : '';
                $sheet->setCellValue('D8', $formattedDate);
                $collection_dateSet = true;
            }

            if (!$drySet) {
                $sheet->setCellValue('C10', ($data->sample_storage_dry == '✔') ? '✔' : '');
                $drySet = true;
            }
            
            if (!$otherSet) {
                $sheet->setCellValue('E10', ($data->sample_storage_other == '✔') ? '✔' : '');
                $otherSet = true;
            }

            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });
            $no = 1;
            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
     
                $sheet->setCellValue('A' . $startingRow, $no);
                $sheet->setCellValue('B' . $startingRow, $data->description ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->production_code ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->best_before ?? '');
                $sheet->setCellValue('G' . $startingRow, $data->quantity_g ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->remarks ?? '');
                $startingRow++;
                $no++;
                // Concatenate all note values into one string with a comma
                if (!empty($data->note)) {
                    if (!empty($noteString)) {
                        $noteString .= ', '; // Add comma if noteString already has content
                    }
                    $noteString .= $data->note; // Append the note value
                }
                
                $sheet->setCellValue('B55', $noteString);
                
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('H67', $supervisorString);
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
                    $drawing->setCoordinates('H62'); // Letakkan di sel J47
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
        header('Content-Disposition: attachment;filename="Retain Sample Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
   } 
}
?>