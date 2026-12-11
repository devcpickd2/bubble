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
class Suhu_ruang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('suhu_ruang_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'suhu_ruang' => $this->suhu_ruang_model->get_all(),
            'active_nav' => 'suhu_ruang',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('suhu_ruang/suhu_ruang');
        $this->load->view('partials/footer');
    }

    public function tambah()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit dan proses file upload jika ada
            $username = $this->session->userdata('nama');  // Ambil username dari session
            // Insert data ke model (model harus sudah disesuaikan dengan parameter yang dibutuhkan)
            $insert = $this->suhu_ruang_model->insert($username);

            // Set flashdata untuk pesan sukses atau gagal
            if ($insert) {
                $this->session->set_flashdata('success_msg', "Data Suhu Ruangan berhasil disimpan");
            } else {
                $this->session->set_flashdata('error_msg', "Gagal menyimpan data Suhu Ruangan");
            }

            // Redirect ke halaman index setelah proses selesai
            redirect('suhu_ruang');
        }

        // Siapkan data untuk ditampilkan di form
        $data = array(
            'suhu_ruang' => $this->suhu_ruang_model->get_all(),
            'active_nav' => 'suhu_ruang',
        );

        // Load view dengan data yang sudah dipersiapkan
        $this->load->view('partials/head', $data);
        $this->load->view('suhu_ruang/create', $data);
        $this->load->view('partials/footer');
    }



    public function edit($uuid)
    {
        $data['data'] = $this->suhu_ruang_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('suhu_ruang/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->suhu_ruang_model->get_by_uuid($uuid); // Ambil data lama untuk gambar

            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(
                'date' => $this->input->post('date'),
                'shift' => $this->input->post('shift'),
                'kondisi' => $this->input->post('kondisi'),
                'problem' => $this->input->post('problem'),
                'tindakan_koreksi' => $this->input->post('tindakan_koreksi'),
                'verifikasi_koreksi' => $this->input->post('verifikasi_koreksi'),
                'produksi' => $this->input->post('produksi'),
                'paraf_produksi' => $this->input->post('paraf_produksi'),
                'supervisor' => $this->input->post('supervisor'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'nama' => $this->input->post('nama')
            );
            // Proses update ke model
            $update = $this->suhu_ruang_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data suhu_ruang berhasil diupdate');
                redirect('suhu_ruang');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal mengupdate data suhu_ruang');
                redirect('suhu_ruang/edit/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'suhu_ruang' => $this->suhu_ruang_model->get_all(),
            'active_nav' => 'suhu_ruang',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('suhu_ruang/edit', $data);
        $this->load->view('partials/footer');
    }

    public function hapus($uuid)
    {
        $delete = $this->suhu_ruang_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data suhu_ruang berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data suhu_ruang');
        }
        redirect('suhu_ruang');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');
        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);
        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/FM QB 16 unregistered Kondisi dan Suhu Ruang (Crispy Bubble).xlsx'; // Path to your template
        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);
        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();
        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set
        $dateSet = false;
        $shiftArray = [];
        $produksiArray = [];
        $namaArray = [];
        $catatanString = ''; // Initialize catatan string to hold concatenated values
        $allData = [];

        // Starting row for the main data
        $startingRow = 13;

        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->suhu_ruang_model->get_by_uuid($uuid);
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
                    $sheet->setCellValue('D7', $data->date ?? '');
                    $dateSet = true;
                }

                // Append unique values to respective arrays
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift;
                }
                if (!empty($data->produksi) && !in_array($data->produksi, $produksiArray)) {
                    $produksiArray[] = $data->produksi;
                }
                if (!empty($data->nama) && !in_array($data->nama, $namaArray)) {
                    $namaArray[] = $data->nama;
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
                for ($i = 0; $i < 4; $i++) {
                    if (isset($kondisiArray[$i]) && (stripos($kondisiArray[$i], 'OK') !== false)) {
                        if (stripos($kondisiArray[$i], 'TIDAK OK') !== false) {
                            $sheet->setCellValue('F' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom F jika "TIDAK OK"
                        } else {
                            $sheet->setCellValue('E' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom E jika "OK"
                        }
                    } else {
                        $sheet->setCellValue('E' . ($startingRow + $i), $kondisiArray[$i] ?? ''); // Tulis nilai asli jika bukan "OK" atau "TIDAK OK"
                    }

                    $sheet->setCellValue('G' . ($startingRow + $i), $problemArray[$i] ?? ''); // Problem
                    $sheet->setCellValue('I' . ($startingRow + $i), $tindakanArray[$i] ?? ''); // Tindakan Koreksi
                    if (isset($verifikasiArray[$i]) && (stripos($verifikasiArray[$i], 'OK') !== false)) {
                        if (stripos($verifikasiArray[$i], 'TIDAK OK') !== false) {
                            $sheet->setCellValue('K' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom K jika "TIDAK OK"
                        } else {
                            $sheet->setCellValue('J' . ($startingRow + $i), '✔'); // Tulis "✔" ke kolom J jika "OK"
                        }
                    } else {
                        $sheet->setCellValue('J' . ($startingRow + $i), $verifikasiArray[$i] ?? ''); // Tulis nilai asli jika bukan "OK" atau "TIDAK OK"
                    }

                }

                // Increment startingRow by 4 for the next block of data
                $startingRow += 4;

                // Concatenate catatan values
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', ';
                    }
                    $catatanString .= $data->catatan;
                }
            }

            // Set unique shift, produksi, and nama values into specified cells
            $sheet->setCellValue('H7', implode(', ', $shiftArray));
            $sheet->setCellValue('B44', 'Diketahui Oleh Produksi: ' . implode(', ', $produksiArray));
            $sheet->setCellValue('B42', 'Diperiksa Oleh Qc: ' . implode(', ', $namaArray));
            $sheet->setCellValue('B23', $catatanString);
        }

        // Output the Excel file
        $writer = IOFactory::createWriter($spreadsheet, 'Xls');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Suhu_Ruang_CB.xls"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }




}
?>