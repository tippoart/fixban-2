<?php 
	/**
	 * 
	 */
	class Logout extends CI_Controller
	{
		function index()
		{
			$this->session->unset_userdata("id_pelanggan");
			$this->session->unset_userdata("nama_pelanggan");
			$this->session->unset_userdata("email_pelanggan");
			$this->session->unset_userdata("password_pelanggan");

			$this->session->set_flashdata('success', 'Anda telah logout');
			redirect('/','refresh');
		}
	}
 ?>