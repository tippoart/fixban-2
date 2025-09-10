<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function index()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("surel", "Surel", "required");
		$this->form_validation->set_rules("password", "Kata Sandi", "required");
		$this->form_validation->set_message("required", "%s wajib diisi");

		if ($this->form_validation->run() == TRUE) {
			$this->load->model("Madmin");
			$output = $this->Madmin->login($inputan);

			if ($output == "ada") {
				$this->session->set_flashdata("success", "Berhasil Login");
				
				redirect('home', 'refresh');
			} else {
				$this->session->set_flashdata("pesan_gagal", "Gagal Login. Periksa kembali surel atau kata sandi.");
				 redirect('/', 'refresh');
			}

		}
		$this->load->view('login');
		$this->load->view('footer');
	}

}
