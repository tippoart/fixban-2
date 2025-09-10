<?php
class Mulasan extends CI_Model
{
    function tampil()
    {
        $this->db->select('ulasan.id_ulasan, ulasan.ulasan_pelanggan, pelanggan.nama_pelanggan, ulasan.balasan_ulasan');
        $this->db->from('ulasan');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = ulasan.id_pelanggan', 'left'); // LEFT JOIN tetap digunakan
        $q = $this->db->get();

        if ($q->num_rows() > 0) {
            return $q->result_array();
        } else {
            return array();
        }
    }



    public function getUlasanById($id_ulasan)
    {
        return $this->db->get_where('ulasan', ['id_ulasan' => $id_ulasan])->row_array();
    }

   public function kirim_ulasan($data) {
        return $this->db->insert('ulasan', $data);
    }

    public function check_ulasan($id_pelanggan)
    {
        $this->db->where('id_pelanggan', $id_pelanggan);
        $query = $this->db->get('ulasan');
        return $query->num_rows() > 0;
    }

    public function get_all_ulasan()
    {
        $this->db->select('ulasan.id_pelanggan, ulasan.ulasan_pelanggan, ulasan.balasan_ulasan, pelanggan.nama_pelanggan');
        $this->db->from('ulasan');
        $this->db->join('pelanggan', 'ulasan.id_pelanggan = pelanggan.id_pelanggan');
        $query = $this->db->get();
        return $query->result();
    }




}
