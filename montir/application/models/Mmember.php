<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Mmember extends CI_Model
{
	
	
	function detail($id_member) {
		$this->db->where('id_member', $id_member);
		$q = $this->db->get('pelanggan');
		$d = $q->row_array();

		return $d;
	}
	function jumlah_member_distrik() {
		$q = $this->db->query("SELECT COUNT(*) as jumlah, nama_distrik_member FROM `pelanggan` GROUP BY nama_distrik_member;");
		$d = $q->result_array();

		return $d;
	}
}

 ?>