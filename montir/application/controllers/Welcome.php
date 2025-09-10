<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	function __construct()
	{
		parent::__construct();

		
	}



	function index()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("email_montir", "Surel", "required|valid_email");
		$this->form_validation->set_rules(
			"password_montir",
			"Kata Sandi"
		);
		$this->form_validation->set_message("required", "%s wajib diisi");

		if ($this->form_validation->run() == TRUE) {

			$this->load->model("Mmontir");
			$output = $this->Mmontir->login($inputan);

			if ($output == "ada") {
				$this->session->set_flashdata("success", "Berhasil Login");
				redirect('home', 'refresh');
			} else {
				$this->session->set_flashdata("pesan_gagal", "Gagal Login. Periksa kembali surel atau kata sandi.");
				redirect('Welcome', 'refresh');
			}
		}

		$this->load->view('login');
	}

	
}
