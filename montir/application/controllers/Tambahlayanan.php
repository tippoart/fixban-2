<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Tambahlayanan extends CI_Controller
{
	function __construct() {
		parent::__construct();
		if (!$this->session->userdata("id_admin")) {
			redirect('/','refresh');
		}
	}

	function index() {
		$this->load->view('header');
		$this->load->view('tambah_layanan');
		$this->load->view('footer');
	}
}
?>
