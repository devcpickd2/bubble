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

class Metal_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('metal_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'metal_spv' => $this->metal_model->get_all(),
            'active_nav' => 'metal_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('metal/metal_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->metal_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('metal/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $uuid = $this->input->post('uuid');
            $existing_data = $this->metal_model->get_by_uuid($uuid);
            $data = array(
                'supervisor' => $this->input->post('supervisor'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'modified_at' => date('Y-m-d H:i:s') 
            );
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
            $update = $this->metal_model->update($uuid, $data);
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Metal Detector Berhasil di Diverifikasi');
                redirect('metal_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Pemeriksaan Metal Detector');
                redirect('metal_spv/edit_spv/' . $uuid);
            }
        }
        $data = array(
            'metal_spv' => $this->metal_model->get_all(),
            'active_nav' => 'metal_spv',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('metal/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->metal_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Metal Detector Berhasil Dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal Menghapus Data Pemeriksaan Metal Detector');
        }
        redirect('metal_spv');
    }

    public function print_multiple_excel()
    {
        $selected_uuids = $this->input->get('uuids');
        $selected_uuids = explode(',', $selected_uuids);
        $filePath = FCPATH . 'assets/excel/Pemeriksaan Metal Detector.xlsx';

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');
        $catatanString = ''; 

        $allData = [];
        $dateSet = false;

        $startingRow = 11;
        if (!empty($selected_uuids)) {
            foreach ($selected_uuids as $uuid) {
                $data = $this->metal_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data;
                }
            }
            $days = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu'
            ];

            if (!$dateSet || !empty($data->date)) {
                $formattedDate = '';
                if (!empty($data->date)) {
                    $dayName = $days[date('l', strtotime($data->date))];
                    $formattedDate = $dayName . ', ' . date('d-m-Y', strtotime($data->date));
                }
                $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $formattedDate);
                $dateSet = true;
            }

            if (!$dateSet || !empty($data->shift)) {
                $sheet->setCellValue('C6', 'Shift : ' . ($data->shift ?? ''));
                $dateSet = true;
            }
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            foreach ($allData as $data) {
                $sheet->setCellValue(
                    'A' . $startingRow, 
                    !empty($data->pukul) ? date('H:i', strtotime($data->pukul)) : ''
                );
                $sheet->setCellValue('B' . $startingRow, $data->nama_produk . " / ". $data->kode_produksi ?? '');
                $sheet->setCellValue('C' . $startingRow, $data->no_program ?? '');
                $sheet->setCellValue(
                    'D' . $startingRow,
                    ($data->fe_d === 'terdeteksi' &&
                       $data->nonfe_d === 'terdeteksi' &&
                       $data->sus_d === 'terdeteksi') ? '✔' : '❌'
                );
                $sheet->setCellValue(
                    'F' . $startingRow,
                    ($data->fe_t === 'terdeteksi' &&
                       $data->nonfe_t === 'terdeteksi' &&
                       $data->sus_t === 'terdeteksi') ? '✔' : '❌'
                );
                $sheet->setCellValue(
                    'H' . $startingRow,
                    ($data->fe_b === 'terdeteksi' &&
                       $data->nonfe_b === 'terdeteksi' &&
                       $data->sus_b === 'terdeteksi') ? '✔' : '❌'
                );

                $sheet->setCellValue('J' . $startingRow, $data->keterangan ?? '');
                $sheet->setCellValue('K' . $startingRow, $data->paraf_qc ?? '');
                $sheet->setCellValue('L' . $startingRow, $data->paraf_produksi ?? '');
                $startingRow++;

                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', ';
                    }
                    $catatanString .= $data->catatan;
                    $sheet->setCellValue('B59', $catatanString);
                }
            }

            if (!empty($data->username)) {
                $namaString = is_array($data->username) ? implode(', ', $data->username) : $data->username;
                $sheet->setCellValue('A70', $namaString);
            }

            if (!empty($data->supervisor)) {
                $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                $sheet->setCellValue('J70', $supervisorString);
            }

            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');

                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(80);
                    $drawing->setWidth(80); 
                    $drawing->setCoordinates('B66');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('A68', 'QR code not found');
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
                    $drawing->setHeight(80);
                    $drawing->setCoordinates('J66'); 
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('E5', 'QR code not found');
                }
            }
        }
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan Metal Detector_Report.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}

?>