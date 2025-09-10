<?php
class Mmontir extends CI_Model
{

    function tampil()
    {
        $q = $this->db->get("montir");
        if ($q->num_rows() > 0) {
            return $q->result_array();
        } else {
            return array();
        }
    }

    function simpan($inputan)
    {


        $this->db->insert('montir', $inputan);
        return true;
    }

    function hapus($id_montir)
    {
        $this->db->where('id_montir', $id_montir);
        $this->db->delete('montir');
    }

    public function detail($id_montir)
    {
        return $this->db->where('id_montir', $id_montir)->get('montir')->row_array();
    }

    public function ubah($inputan, $id_montir)
    {
        // Periksa apakah input tidak kosong
        if (!empty($inputan)) {
            $this->db->where('id_montir', $id_montir);
            $this->db->update('montir', $inputan);
        }
    }

   

}
