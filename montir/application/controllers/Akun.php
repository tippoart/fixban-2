<?php

class Akun extends CI_Controller
{
	function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata("id_montir")) {
			redirect('/', 'refresh');
		}
	}

	function profil()
	{
		$this->load->view('profil');
	}


	function ubah_profil()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("email_montir", "Surel", "required");
		$this->form_validation->set_rules("nama_montir", "Nama Lengkap", "required");
		$this->form_validation->set_rules('password_montir', 'Kata sandi', 'min_length[11]');
		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message('min_length', ' %s harus memiliki minimal %s karakter');

		if ($this->form_validation->run() == TRUE) {
			$this->load->model('Mmontir');
			$id_montir = $this->session->userdata("id_montir");
			$this->Mmontir->ubah($inputan, $id_montir);

			$this->session->set_flashdata('success', 'Akun telah diubah');
			redirect('Akun/profil', 'refresh');
		}
	}
}
