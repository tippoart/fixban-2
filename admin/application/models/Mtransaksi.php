<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * 
 */
class Mtransaksi extends CI_Model
{

	function tampil()
	{
		$q = $this->db->get('transaksi');
		$d = $q->result_array();
		return $d;
	}
	function transaksi_member_jual($id_member)
	{
		$this->db->where('id_member_jual', $id_member);
		$q = $this->db->get('transaksi');
		$d = $q->result_array();
		return $d;
	}
	function transaksi_member_beli($id_member)
	{
		$this->db->where('id_member_beli', $id_member);
		$q = $this->db->get('transaksi');
		$d = $q->result_array();
		return $d;
	}

	function detail($id_transaksi)
	{
		$this->db->where('id_transaksi', $id_transaksi);
		$q = $this->db->get('transaksi');
		$d = $q->row_array();

		return $d;
	}

	function transaksi_detail($id_transaksi)
	{
		$this->db->where('id_transaksi', $id_transaksi);
		$q = $this->db->get('transaksi_detail');
		$d = $q->result_array();

		return $d;
	}

	function hapus_transaksi($id)
	{
		$this->db->query('SET FOREIGN_KEY_CHECKS = 0'); 
		$this->db->where('id_transaksi', $id);
		$this->db->delete('transaksi');
		$this->db->query('SET FOREIGN_KEY_CHECKS = 1'); 
		return $this->db->affected_rows() > 0; 
	}

}
