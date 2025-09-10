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



    function updateBalasan($id_ulasan, $balasan)
    {
        // Pastikan id_ulasan ada sebelum update
        if (isset($id_ulasan) && !empty($id_ulasan)) {
            // Mengupdate kolom balasan_ulasan di tabel ulasan berdasarkan id_ulasan
            $this->db->where('id_ulasan', $id_ulasan);
            $this->db->update('ulasan', $balasan); // Update data
            return true;
        } else {
            return false;
        }
    }


    function hapus($id_ulasan)
    {
        $this->db->where('id_ulasan', $id_ulasan);
        $this->db->delete('ulasan');
    }

    public function detail($id_ulasan)
    {
        return $this->db->where('id_ulasan', $id_ulasan)->get('ulasan')->row_array();
    }
}
