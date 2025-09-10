<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('Mmember');

        if (!$this->session->userdata('id_admin')) {
            redirect('/', 'refresh');
        }
    }

    public function index()
    {
        // Ambil total pendapatan mingguan per hari
        $data['weekly_revenue'] = $this->Mmember->get_weekly_revenue();

     
        $this->load->view('header');
        $this->load->view('home', $data);
        $this->load->view('footer');
    }



   


}