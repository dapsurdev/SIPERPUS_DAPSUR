<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Petugas extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        // cek session yang login
        if ($this->session->userdata('status') != "petugas_login") {
            redirect(base_url() . 'login?alert=belum_login');
        }
    }

    function index()
    {
        $this->load->view('petugas/v_header');
        $this->load->view('petugas/v_index');

        $this->load->view('petugas/v_footer');
    }
}
