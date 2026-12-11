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
class Kondisi_kerja_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kondisi_kerja_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');

        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'kondisi_kerja_spv' => $this->kondisi_kerja_model->get_all(),
            'active_nav' => 'kondisi_kerja_spv',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/kondisi_kerja_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->kondisi_kerja_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/edit_spv', $data);
        $this->load->view('partials/footer');
    }


    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->kondisi_kerja_model->get_by_uuid($uuid);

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
            $update = $this->kondisi_kerja_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Kondisi Kerja Selama Produksi Berhasil');
                redirect('kondisi_kerja_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi Kondisi Kerja Selama Produksi');
                redirect('kondisi_kerja/edit_spv/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'kondisi_kerja_spv' => $this->kondisi_kerja_model->get_all(),
            'active_nav' => 'kondisi_kerja_spv',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/edit_spv', $data);
        $this->load->view('partials/footer');
    }


    public function hapus($uuid)
    {
        $delete = $this->kondisi_kerja_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data Kondisi Kerja Selama Produksi Dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal Menghapus Kondisi Kerja Selama Produksi');
        }
        redirect('kondisi_kerja_spv');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');
        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);
        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Kondisi Kerja Selama Produksi.xlsx'; // Path to your template
        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);
        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();
        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set
        $dateSet = false;
        $areaSet = false;
        $shiftArray = [];
        $areaArray = [];
        $produksiArray = [];
        $namaArray = [];
        $catatanString = ''; // Initialize catatan string to hold concatenated values
        $allData = [];

        // Starting row for the main data
        $startingRow = 11;

        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->kondisi_kerja_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data;
                }
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Process sorted data
            foreach ($allData as $data) {
                // Set date only once
                if (!$dateSet || !empty($data->date)) {
                    $formattedDate = "Hari / Tanggal : " . ($data->date ?? '');
                    $sheet->setCellValue('A6', $formattedDate);
                    $dateSet = true;
                }
                if (!empty($data->area) && !in_array($data->area, $areaArray)) {
                    $areaArray[] = $data->area;
                }
                
                // Append unique values to respective arrays
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift;
                }

                // Split values by comma for each column and write to respective rows
                $kondisiArray = explode(',', $data->kondisi ?? '');
                $problemArray = explode(',', $data->problem ?? '');
                $tindakanArray = explode(',', $data->tindakan_koreksi ?? '');
                $verifikasiArray = explode(',', $data->verifikasi_koreksi ?? '');

                // Determine the maximum number of rows required for this data
                $maxRows = max(
                    count($kondisiArray),
                    count($problemArray),
                    count($tindakanArray),
                    count($verifikasiArray)
                );

                // Write data to the sheet, ensuring it fits within 4 rows
                for ($i = 0; $i < 2; $i++) {
                    if ($i === 0) {
                    $tanggalFormat = !empty($data->pukul) 
                    ? date('H:i', strtotime($data->pukul)) 
                    : '';
                    $sheet->mergeCells('A' . $startingRow . ':A' . ($startingRow + 1));
                    $sheet->setCellValue('A' . $startingRow, $tanggalFormat);

                    $sheet->getStyle('A' . $startingRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A' . $startingRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    } 
                    if (isset($kondisiArray[$i]) && (stripos($kondisiArray[$i], 'OK') !== false)) {
                        if (stripos($kondisiArray[$i], 'TIDAK OK') !== false) {
                            $sheet->setCellValue('D' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom F jika "TIDAK OK"
                        } else {
                            $sheet->setCellValue('C' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom E jika "OK"
                        }
                    } else {
                        $sheet->setCellValue('C' . ($startingRow + $i), $kondisiArray[$i] ?? ''); // Tulis nilai asli jika bukan "OK" atau "TIDAK OK"
                    }

                    $sheet->setCellValue('E' . ($startingRow + $i), $problemArray[$i] ?? ''); // Problem
                    $sheet->setCellValue('F' . ($startingRow + $i), $tindakanArray[$i] ?? ''); // Tindakan Koreksi
                    // Kolom G: Paraf QC
                    if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                        $sheet->setCellValue('G' . ($startingRow + $i), '✔');
                    } else {
                        $sheet->setCellValue('G' . ($startingRow + $i), '');
                    }
                    
                    // Kolom H: Paraf Produksi
                    if (!empty($data->paraf_produksi) && $data->paraf_produksi === '✔') {
                        $sheet->setCellValue('H' . ($startingRow + $i), '✔');
                    } else {
                        $sheet->setCellValue('H' . ($startingRow + $i), '');
                    }

                }

                // Increment startingRow by 4 for the next block of data
                $startingRow += 2;

                // Concatenate catatan values
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', ';
                    }
                    $catatanString .= $data->catatan;
                }
            }
            if (!empty($data->nama)) {
                $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                $sheet->setCellValue('A54', $namaString);
            }
            
            if (!empty($data->supervisor)) {
                $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                $sheet->setCellValue('G54', $supervisorString);
            }

            // Set unique shift, produksi, and nama values into specified cells
            $sheet->setCellValue('E6', 'Shift : ' . implode(', ', $shiftArray));
            $sheet->setCellValue('F6', 'Area Produksi : ' . implode(', ', $areaArray));
            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $qrPath = !empty($data->qrcode_qc) ? FCPATH . $data->qrcode_qc : '';
            
                if (!empty($qrPath) && file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath(realpath($qrPath)); // Ensure correct file path
                    $drawing->setHeight(50); // Set QR code height
                    $drawing->setCoordinates('A49'); // Place QR Code in cell A49
                    $drawing->setWorksheet($sheet);
                } else {
                    log_message('error', 'QR Code QC not found at: ' . $qrPath);
                    $sheet->setCellValue('A49', 'QR code not found');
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
                    $drawing->setCoordinates('G49'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('G49', 'QR code not found');
                }
            }
        
        }

        // Output the Excel file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Kondisi Kerja.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }


}
?>