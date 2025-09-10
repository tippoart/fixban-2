<?php 

class Akun extends CI_Controller
{
	function __construct() {
		parent::__construct();

		if (!$this->session->userdata("id_admin")) {
			redirect('/','refresh');
		}
	}
	
	function profil_admin()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("email","Surel","required");
		$this->form_validation->set_rules("nama","Nama Lengkap","required");
		$this->form_validation->set_rules('password', 'Kata sandi', 'min_length[11]');
		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message('min_length', ' %s harus memiliki minimal %s karakter');

		if ($this->form_validation->run()==TRUE) {
			$this->load->model('Madmin');
			$id_admin = $this->session->userdata("id_admin");
			$this->Madmin->ubah($inputan,$id_admin);

			$this->session->set_flashdata('success', 'Akun telah diubah');
			redirect('home','refresh');
		}
		$this->load->view('header');
		$this->load->view('profil_admin');
		$this->load->view('footer');
	}
}
?>