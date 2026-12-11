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

class Kon_asing_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kon_asing_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'kon_asing_spv' => $this->kon_asing_model->get_all(),
            'active_nav' => 'kon_asing_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/kon_asing_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->kon_asing_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->kon_asing_model->get_by_uuid($uuid);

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
            $update = $this->kon_asing_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Kontaminasi Benda Asing Berhasil');
                redirect('kon_asing_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Kontaminasi Benda Asing');
                redirect('kon_asing/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'kon_asing' => $this->kon_asing_model->get_all(),
            'active_nav' => 'kon_asing_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/edit_spv', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->kon_asing_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Kontaminasi Benda Asing berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data Kontaminasi Benda Asing');
        }
        redirect('kon_asing_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array 
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Kontaminasi Benda Asing.xlsx'; // Path to your template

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

        $shiftArray = [];
        // Starting row for the main data (A11 onwards)
        $startingRow = 11;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->kon_asing_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }
            
            if (!$dateSet || !empty($data->tanggal)) {
            $tanggal = $data->tanggal ?? '';
            if (!empty($tanggal)) {
                // Ubah string tanggal menjadi timestamp
                $timestamp = strtotime($tanggal);
                // Format: Hari, dd mm yyyy
                $formattedDate = date('l, d m Y', $timestamp); 
                // Ubah nama hari ke Bahasa Indonesia
                $namaHari = [
                    'Monday'    => 'Senin',
                    'Tuesday'   => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday'  => 'Kamis',
                    'Friday'    => 'Jumat',
                    'Saturday'  => 'Sabtu',
                    'Sunday'    => 'Minggu'
                ];
                $day = date('l', $timestamp);
                $formattedDate = str_replace($day, $namaHari[$day], $formattedDate);
            } else {
                $formattedDate = '';
            }
        
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $formattedDate);
            $dateSet = true;
            }

            // Append unique values to respective arrays
            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }
            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            foreach ($allData as $data) {
                // Tentukan tinggi baris default
                $rowHeight = 80; // bisa disesuaikan dengan tinggi gambar
                $sheet->getRowDimension($startingRow)->setRowHeight($rowHeight);
            
                // Tulis data teks
                $sheet->setCellValue('A' . $startingRow, $data->pukul ?? '');
                $sheet->setCellValue('B' . $startingRow, $data->jenis_kontaminan ?? '');
            
                $sheet->getStyle('D' . $startingRow)->getAlignment()->setWrapText(true);
                $sheet->setCellValue('D' . $startingRow, ($data->kode_produksi ?? '') . " / " . ($data->kode_produksi ?? ''));
            
                $sheet->setCellValue('E' . $startingRow, $data->tahapan ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->keterangan ?? '');
                $sheet->setCellValue('G' . $startingRow, $data->paraf_qc ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->paraf_produksi ?? '');
            
                // Tambahkan gambar Bukti
                if (!empty($data->bukti) && file_exists('./uploads/bukti/' . $data->bukti)) {
                    $drawing = new Drawing();
                    $drawing->setName('Bukti');
                    $drawing->setDescription('Bukti');
                    $drawing->setPath('./uploads/bukti/' . $data->bukti);
            
                    // Sesuaikan tinggi gambar agar muat di cell
                    $drawingHeight = 70; 
                    $drawing->setHeight($drawingHeight);
            
                    $drawing->setCoordinates('C' . $startingRow);
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
            
                    // Jika ingin tinggi row otomatis mengikuti gambar:
                    $sheet->getRowDimension($startingRow)->setRowHeight($drawingHeight + 10); // beri sedikit margin
                } else {
                    $sheet->setCellValue('C' . $startingRow, 'Tidak ada bukti');
                }
            
                // Concatenate semua catatan
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', ';
                    }
                    $catatanString .= $data->catatan;
                }
            
                // Nama
                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('A33', $namaString);
                }
            
                // Supervisor
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('G33', $supervisorString);
                }
            
                $startingRow++;
            }

            // After the loop, set the final unique shift values and concatenated catatan strings in the cells
            $sheet->setCellValue('D6', 'Shift : ' . implode(', ', $shiftArray));
            $sheet->setCellValue('B22', $catatanString); // For concatenated catatan in cell B23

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
                    $drawing->setCoordinates('A28');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('A28', 'QR code not found');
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
                    $drawing->setCoordinates('G28'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('G28', 'QR code not found');
                }
            }
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Kontaminasi Benda Asing_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }

    
}
?>