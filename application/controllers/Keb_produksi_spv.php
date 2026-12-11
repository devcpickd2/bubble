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
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Mpdf\Mpdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class keb_produksi_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('keb_produksi_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'keb_produksi_spv' => $this->keb_produksi_model->get_all(),
            'active_nav' => 'keb_produksi_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/keb_produksi_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->keb_produksi_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->keb_produksi_model->get_by_uuid($uuid);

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
            $update = $this->keb_produksi_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Kebersihan Ruang Produksi Berhasil');
                redirect('keb_produksi_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Kebersihan Ruang Produksi');
                redirect('keb_produksi/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'keb_produksi' => $this->keb_produksi_model->get_all(),
            'active_nav' => 'keb_produksi_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->keb_produksi_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Kebersihan Ruang Produksi berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Kebersihan Ruang Produksi');
        }
        redirect('keb_produksi_spv');
    }

  public function print_multiple_excel()
{
    // Get selected UUIDs
    $selected_uuids = $this->input->get('uuids');
    $selected_uuids = explode(',', $selected_uuids);

    // Path ke template Excel
    $filePath = FCPATH . 'assets/excel/Kebersihan Ruang Produksi.xlsx';
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getActiveSheet();

    // Variabel bantu
    $allData = [];
    $dateSet = false;
    $shiftArray = [];

    // Mapping area → baris sesuai template
    $mapping = [
        "Mixer" => [
            "Lantai" => 11,
            "Dinding" => 12,
            "Pintu_dan_Curtain" => 13,
            "Langit_-_langit" => 14,
            "Lampu_dan_Cover" => 15,
            "Mesin_Mixer" => 16,
            "Exhaust_fan" => 17,
        ],
        "Extruder" => [
            "Lantai" => 19,
            "Dinding" => 20,
            "Langit_-_langit" => 21,
            "Lampu_dan_Cover" => 22,
            "Mesin_Ekstruder" => 23,
            "Pisau_Ekstruder" => 24,
            "Mold_Plate" => 25,
        ],
        "Dryer" => [
            "Lantai" => 27,
            "Dinding" => 28,
            "Langit_-_langit" => 29,
            "Lampu_dan_Cover" => 30,
            "Mesin_Dryer" => 31,
            "Conveyor_dan_Cover_Dryer" => 32,
        ],
        "Cooler_dan_Sifter" => [
            "Lantai" => 34,
            "Dinding" => 35,
            "Langit_-_langit" => 36,
            "Lampu_dan_Cover" => 37,
            "Mesin_Sifter" => 38,
        ],
        "Packing" => [
            "Lantai" => 40,
            "Dinding" => 41,
            "Langit_-_langit" => 42,
            "Lampu_dan_Cover" => 43,
            "Conveyor_dan_Bucket_Elevator" => 44,
            "Mesin_Sealer" => 45,
        ],
    ];

    if (!empty($selected_uuids)) {
        foreach ($selected_uuids as $uuid) {
            $data = $this->keb_produksi_model->get_by_uuid($uuid);
            if (!empty($data)) {
                $allData[] = $data;
            }
        }

        // Urutkan berdasarkan created_at
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Isi header tanggal sekali saja
       if (!$dateSet && !empty($allData[0]->tanggal)) {
            $hari    = date('l', strtotime($allData[0]->tanggal)); // nama hari (English)
            $tanggal = date('d-m-Y', strtotime($allData[0]->tanggal));
        
            // translate hari ke Indonesia
            $hariList = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu'
            ];
        
            $hariIndo = $hariList[$hari] ?? $hari;
        
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hariIndo . ', ' . $tanggal);
            $dateSet = true;
        }

        foreach ($allData as $data) {
            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }
        }
        $sheet->setCellValue('C6', 'Shift : ' . implode(', ', $shiftArray));

        // Mulai isi data ke tabel sesuai area_data (JSON)
        foreach ($allData as $data) {
            if (!empty($data->area_data)) {
                $area_data = json_decode($data->area_data, true);
        
                foreach ($area_data as $area => $items) {
                    foreach ($items as $item => $val) {
                        if (isset($mapping[$area][$item])) {
                            $row = $mapping[$area][$item];
        
                            // Kolom kondisi
                            if (!empty($val['bersih'])) {
                                $sheet->setCellValue('B' . $row, '✔');
                                $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
                            if (!empty($val['kotor'])) {
                                $sheet->setCellValue('C' . $row, $val['kotor']);
                                $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
        
                            // Kolom problem M
                            if (!empty($val['keterangan'])) {
                                $sheet->setCellValue('D' . $row, $val['keterangan']);
                                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
        
                            // Kolom tindakan koreksi
                            if (!empty($val['tindakan'])) {
                                $sheet->setCellValue('E' . $row, $val['tindakan']);
                                $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
        
                            // Paraf QC
                            if (!empty($data->paraf_qc)) {
                                $sheet->setCellValue('F' . $row, $data->paraf_qc);
                                $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
        
                            // Paraf Produksi
                            if (!empty($data->paraf_supervisor)) {
                                $sheet->setCellValue('G' . $row, $data->paraf_supervisor);
                                $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            }
                            if (!empty($data->nama)) {
                                $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                                $sheet->setCellValue('A59', $namaString);
                            }
            
                            if (!empty($data->supervisor)) {
                                $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                                $sheet->setCellValue('E59', $supervisorString);
                            }
                        }
                    }
                }
            }
        }

        $lastData = end($allData);
        if (!empty($lastData)) {
            // QR QC
            if (!empty($lastData->paraf_qc) && $lastData->paraf_qc === '✔') {
                $uuid = $lastData->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');

                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(60);
                    $drawing->setCoordinates('A56');
                    $drawing->setOffsetX(120);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
                }
            }

            // QR Produksi
            if (!empty($lastData->paraf_supervisor) && $lastData->paraf_supervisor === '✔') {
                $uuid = $lastData->uuid;
                $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

                if (file_exists($qrPath)) {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('QRCode Prod');
                    $drawing->setDescription('QRCode Prod Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(60);
                    $drawing->setCoordinates('E56');
                    $drawing->setOffsetX(120);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
                }
            }
        }
    }

    // Output Excel
    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="keb_produksi_Multiple_Report.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
}



    
}
?>