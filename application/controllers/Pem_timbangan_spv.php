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
class Pem_timbangan_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_timbangan_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'pem_timbangan_spv' => $this->pem_timbangan_model->get_all(),
            'active_nav' => 'pem_timbangan_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('pem_timbangan/pem_timbangan_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->pem_timbangan_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_timbangan/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->pem_timbangan_model->get_by_uuid($uuid);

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
            $update = $this->pem_timbangan_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Pemeriksaan Timbangan Berhasil');
                redirect('pem_timbangan_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Pemeriksaan Timbangan');
                redirect('pem_timbangan/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'pem_timbangan' => $this->pem_timbangan_model->get_all(),
            'active_nav' => 'pem_timbangan_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('pem_timbangan/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->pem_timbangan_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Timbangan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Pemeriksaan Timbangan');
        }
        redirect('pem_timbangan_spv');
    }

    public function print_multiple_excel()
    {
        $selected_uuids = $this->input->get('uuids');
        $selected_uuids = explode(',', $selected_uuids);
        $filePath = FCPATH . 'assets/excel/Pemeriksaan Timbangan.xlsx';
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        $catatanString = '';
        $allData = [];
        $dateSet = false;
        $shiftArray = [];
        $startingRow = 11;

        if (!empty($selected_uuids)) {
            foreach ($selected_uuids as $uuid) {
                $data = $this->pem_timbangan_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data;
                }
            }

            if (!$dateSet || !empty($data->tanggal)) {
                $sheet->setCellValue('A6', 'hari / Tanggal : ' . ($data->tanggal ?? ''));
                $dateSet = true;
            }

            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }

            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Define column letters for horizontal placement
            $columns = range('D', 'Z'); // Expands up to column Z (adjust if needed)

            foreach ($allData as $index => $data) {
                $sheet->setCellValue('A' . $startingRow, $data->kode_timbangan ?? '');
                $sheet->setCellValue('B' . $startingRow, $data->kapasitas_model_lokasi . " / " . $data->model . " / " . $data->lokasi ?? '');
                $sheet->setCellValue('L' . $startingRow, $data->keterangan ?? '');

                // **Place `pukul` and `standar_g` Horizontally**
                if (isset($columns[$index])) {
                    $col = $columns[$index];
                    $sheet->setCellValue($col . '9', $data->pukul ?? '');
                    $sheet->setCellValue($col . '10', $data->standar_g ?? '');
                }

                // **Place `pemeriksaan` Diagonally**
                $row = 11 + $index; // Start at row 11, then increase per entry
                if (isset($columns[$index])) {
                    $col = $columns[$index];
                    $sheet->setCellValue($col . $row, $data->pemeriksaan ?? '');
                }

                $startingRow++;

                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', ';
                    }
                    $catatanString .= $data->catatan;
                }

                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('B40', $namaString);
                }

                if (!empty($data->produksi)) {
                    $produksiString = is_array($data->produksi) ? implode(', ', $data->produksi) : $data->produksi;
                    $sheet->setCellValue('G40', $produksiString);
                }

                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('M40', $supervisorString);
                }
            }

            $sheet->setCellValue('E6', implode(', ', $shiftArray));
            $sheet->setCellValue('B30', $catatanString);

            // QR Codes
            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');
                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(80);
                    $drawing->setWidth(80  );
                    $drawing->setCoordinates('B35');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('B35', 'QR code not found');
                    log_message('error', "QR Code QC not found for UUID: " . ($uuid ?? 'Unknown UUID'));
                }
            }

            if (!empty($data->paraf_produksi) && $data->paraf_produksi === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathProduksi = realpath(FCPATH . 'uploads/qrcode_produksi/' . $uuid . '.png');
                if ($uuid && file_exists($qrPathProduksi)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode Produksi');
                    $drawing->setDescription('QRCode Produksi Image');
                    $drawing->setPath($qrPathProduksi);
                    $drawing->setHeight(80);
                    $drawing->setWidth(80);
                    $drawing->setCoordinates('G35');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('G35', 'QR code not found');
                    log_message('error', "QR Code Produksi not found for UUID: " . ($uuid ?? 'Unknown UUID'));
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
                    $drawing->setCoordinates('M35');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('M35', 'QR code not found');
                }
            }
        }

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan Timbangan_Report.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

}
?>