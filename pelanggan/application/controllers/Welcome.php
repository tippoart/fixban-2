<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	function __construct()
	{
		parent::__construct();

		$this->load->model('Mlayanan');
		$this->load->model('Mulasan');
		
	}


	public function index()
	{
		$data['ulasan'] = $this->Mulasan->get_all_ulasan();
		$data["layanan"] = $this->Mlayanan->tampil();
		$this->load->view('home', $data);
	}

	function login()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("email_pelanggan", "Surel", "required|valid_email");
		$this->form_validation->set_rules(
			"password_pelanggan",
			"Kata Sandi",
			"required"
		);
		$this->form_validation->set_message("required", "%s wajib diisi");

		if ($this->form_validation->run() == TRUE) {

			$this->load->model("Mpelanggan");
			$output = $this->Mpelanggan->login($inputan);

			if ($output == "ada") {
				$this->session->set_flashdata("success", "Berhasil Login");
				redirect('home', 'refresh');
			} else {
				$this->session->set_flashdata("pesan_gagal", "Gagal Login. Periksa kembali surel atau kata sandi.");
				redirect('Welcome/login', 'refresh');
			}
		}

		$this->load->view('login');
	}

	function daftar()
	{
		// Aturan validasi
		$this->form_validation->set_rules("email_pelanggan", "Surel", "required|valid_email");
		$this->form_validation->set_rules("nama_pelanggan", "Nama", "required");
		$this->form_validation->set_rules(
			"password_pelanggan",
			"Kata Sandi",
			"required|min_length[11]|regex_match[/^(?=.*[a-zA-Z])(?=.*\d).+$/]"
		);
		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message("min_length", "%s harus memiliki maksimal %s karakter");
		$this->form_validation->set_message("regex_match", "%s harus berupa kombinasi huruf dan angka");


		if ($this->form_validation->run() == FALSE) {

			$this->load->view('daftar');
		} else {

			$inputan = $this->input->post();

			if ($inputan) {
				$this->load->model('Mpelanggan');
				$this->Mpelanggan->simpan($inputan);

				$this->session->set_flashdata('success', 'Akun Anda Berhasil Disimpan, Silahkan Login');
				redirect('Welcome/login', 'refresh');
			} else {
				$this->session->set_flashdata('error', 'Gagal masuk, periksa surel dan kata sandi');
				redirect('/', 'refresh');
			}
		}
	}



}
