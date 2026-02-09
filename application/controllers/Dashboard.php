<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();


        $this->load->model('Admin_model', 'admin');
        $this->load->model('Data_apd_model', 'data_apd');
        $this->load->model('pengajuan_model', 'pengajuan_apd');

    }

    public function index()
    {
        $data['title'] = "Dashboard";
        $data['total_apd'] = $this->data_apd->total_apd();
        $data['total_request'] = $this->pengajuan_apd->total_request();


        // Ambil jumlah pengguna berdasarkan peran
        $data['super_admin_count'] = $this->admin->count_users_by_role('Super Admin');
        $data['admin_count'] = $this->admin->count_users_by_role('Admin');
        $data['gm_tl_count'] = $this->admin->count_users_by_role('GM');
        $data['vendor_count'] = $this->admin->count_users_by_role('Vendor');

        // Load template dengan data
        $this->template->load('templates/dashboard', 'dashboard', $data);
    }
}
