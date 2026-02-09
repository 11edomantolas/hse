<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajuan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Data_apd_model');
        $this->load->model('Pengajuan_model');
        $this->load->library('form_validation');
        $this->load->library('email');

    }

    /**
     * Tampilkan form pengajuan
     */
    public function index()
    {
        $data['apd'] = $this->Data_apd_model->get_all();
        $this->load->view('pengajuan/index', $data);
    }

    /**
     * Simpan pengajuan APD
     */
    public function store()
    {
        // ===============================
        // VALIDATION RULES (HEADER)
        // ===============================
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('departemen', 'Departemen', 'required|trim');
        $this->form_validation->set_rules('jenis_permintaan', 'Jenis Permintaan', 'required');
        $this->form_validation->set_rules('description', 'Keterangan', 'trim');

        if ($this->form_validation->run() === FALSE) {
            redirect('pengajuan');
        }

        // ===============================
        // DATA HEADER PENGAJUAN
        // ===============================
        $data_pengajuan = [
            'nama' => $this->input->post('nama', true),
            'jenis_kelamin' => $this->input->post('jenis_kelamin', true),
            'departemen' => $this->input->post('departemen', true),
            'jenis_permintaan' => $this->input->post('jenis_permintaan', true),
            'keterangan' => $this->input->post('description', true),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $apd = $this->input->post('apd');

        // ===============================
        // VALIDASI DETAIL APD
        // ===============================
        if (empty($apd)) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Minimal harus memilih 1 APD.</div>'
            );
            redirect('pengajuan');
        }

        foreach ($apd as $item) {
            if (empty($item['id_apd']) || empty($item['jumlah'])) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">Data APD tidak lengkap.</div>'
                );
                redirect('pengajuan');
            }
        }

        // ===============================
        // SIMPAN KE DATABASE (TRANSAKSI)
        // ===============================
        $this->db->trans_begin();

        // Simpan header
        $pengajuan_id = $this->Pengajuan_model->insert_pengajuan($data_pengajuan);

        // Simpan detail
        $detail = [];
        foreach ($apd as $item) {

            // ambil nama APD berdasarkan id
            $apd_data = $this->Data_apd_model->get_by_id($item['id_apd']);

            $detail[] = [
                'id_pengajuan' => $pengajuan_id,
                'nama_apd' => $apd_data->nama_apd,
                'jumlah' => $item['jumlah']
            ];
        }

        $this->Pengajuan_model->insert_detail($detail);


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Terjadi kesalahan saat menyimpan data.</div>'
            );
        } else {
            $this->db->trans_commit();

            // KIRIM EMAIL KE ADMIN
            $this->send_email_admin($data_pengajuan, $detail);

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success">Permintaan APD berhasil dikirim.</div>'
            );
        }


        redirect('pengajuan');
    }
    private function send_email_admin($pengajuan, $detail)
    {
        $this->email->from('mantolasedo@gmail.com', 'Pengajuan APD');
        $this->email->to('11edomantolas@gmail.com');
        $this->email->subject('Pengajuan APD Baru');

        $message = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #333;
        }
        h3 {
            margin-bottom: 10px;
        }
        h4 {
            margin-top: 25px;
            margin-bottom: 10px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        .table-info td {
            padding: 6px 8px;
            vertical-align: top;
        }
        .table-detail th,
        .table-detail td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .table-detail th {
            background-color: #f5f5f5;
            text-align: left;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<h3>Pengajuan APD Baru</h3>
<p>Berikut adalah data pengajuan Alat Pelindung Diri (APD):</p>

<table class="table-info">
    <tr>
        <td width="30%"><strong>Nama</strong></td>
        <td width="70%">: ' . $pengajuan['nama'] . '</td>
    </tr>
    <tr>
        <td><strong>Jenis Kelamin</strong></td>
        <td>: ' . $pengajuan['jenis_kelamin'] . '</td>
    </tr>
    <tr>
        <td><strong>Departemen</strong></td>
        <td>: ' . $pengajuan['departemen'] . '</td>
    </tr>
    <tr>
        <td><strong>Jenis Permintaan</strong></td>
        <td>: ' . ucfirst($pengajuan['jenis_permintaan']) . '</td>
    </tr>
    <tr>
        <td><strong>Keterangan</strong></td>
        <td>: ' . (!empty($pengajuan['keterangan']) ? $pengajuan['keterangan'] : '-') . '</td>
    </tr>
</table>

<h4>Detail APD</h4>

<table class="table-detail">
    <tr>
        <th width="70%">Nama APD</th>
        <th width="30%" style="text-align:center;">Jumlah</th>
    </tr>';


        foreach ($detail as $d) {
            $message .= '
    <tr>
        <td>' . $d['nama_apd'] . '</td>
        <td style="text-align:center;">' . $d['jumlah'] . '</td>
    </tr>';
        }

        $message .= '
    </table>

    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem pengajuan APD.<br>
        Mohon tidak membalas email ini.</p>
    </div>

    </body>
</html>';

        $this->email->message($message);
        $this->email->send();

    }

    public function history()
    {
        $data['title'] = 'History Pengajuan APD';
        $data['history'] = $this->Pengajuan_model->get_history();
        $this->template->load('templates/dashboard', 'riwayat/index', $data);
    }

    // ================= EXPORT EXCEL =================
    public function export_excel()
    {
        $data['rows'] = $this->Pengajuan_model->get_history_with_detail();
        $this->load->view('export/riwayat_apd_excel', $data);
    }

    // ================= EXPORT PDF =================
    public function export_pdf()
    {
        $data['rows'] = $this->Pengajuan_model->get_history_with_detail();

        $filename = 'Riwayat_Pengajuan_APD_' . date('H-i-s');

        $this->load->library('pdf');
        $html = $this->load->view('export/riwayat_apd_pdf', $data, true);

        $this->pdf->generate($html, $filename);
    }

}


