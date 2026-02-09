<?php
defined('BASEPATH') or exit('No direct script access allowed');

class APD extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Data_apd_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data = [
            'title' => 'Data APD',
            'apd' => $this->Data_apd_model->get_all(),
            'active' => 'apd'
        ];

        $this->template->load('templates/dashboard', 'apd/data', $data);
    }

    public function add()
    {
        $data['title'] = 'Tambah Data APD';

        $this->form_validation->set_rules(
            'nama_apd',
            'Nama APD',
            'required|trim'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->template->load('templates/dashboard', 'apd/add', $data);
            return;
        }

        $nama = $this->input->post('nama_apd', true);

        if ($this->Data_apd_model->cek_duplikat($nama)) {
            $this->session->set_flashdata('error', 'Nama apd sudah ada');
            redirect('apd/add');
        }

        $this->Data_apd_model->insert([
            'nama_apd' => $nama
        ]);

        redirect('apd');
    }

    public function edit($id)
    {
        $apd = $this->Data_apd_model->get_by_id($id);
        if (!$apd)
            show_404();

        $data = [
            'title' => 'Edit Data apd',
            'apd' => $apd
        ];

        $this->form_validation->set_rules(
            'nama_apd',
            'Nama apd',
            'required|trim'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->template->load('templates/dashboard', 'apd/edit', $data);
            return;
        }

        $nama = $this->input->post('nama_apd', true);

        if ($this->Data_apd_model->cek_duplikat($nama, $id)) {
            $this->session->set_flashdata('error', 'Nama apd sudah ada');
            redirect('apd/edit/' . $id);
        }

        $this->Data_apd_model->update($id, [
            'nama_apd' => $nama
        ]);

        redirect('apd');
    }

    public function hapus($id)
    {
        $this->Data_apd_model->delete($id);
        redirect('apd');
    }
}
