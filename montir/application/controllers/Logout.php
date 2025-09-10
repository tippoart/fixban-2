<?php 
	/**
	 * 
	 */
	class Logout extends CI_Controller
	{
		function index()
		{
			$this->session->unset_userdata("id_montir");
			$this->session->unset_userdata("nama_montir");
			$this->session->unset_userdata("email_montir");

			$this->session->set_flashdata('success', 'Anda telah logout');
			redirect('/','refresh');
		}
	}
 ?>