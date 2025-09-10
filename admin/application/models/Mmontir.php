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

    public function hapus($id_montir)
    {
        $this->db->where('id_montir', $id_montir);
        if ($this->db->delete('montir')) {
            return true; 
        } else {
            return false; 
        }
    }


    public function detail($id_montir)
    {
        return $this->db->get_where('montir', ['id_montir' => $id_montir])->row_array();
    }

    public function ubah($inputan, $id_montir)
    {
        // Hash password jika diisi
        if (!empty($inputan["password_montir"])) {
            $inputan['password_montir'] = sha1($inputan['password_montir']);
        } else {
            unset($inputan['password_montir']);
        }
        $this->db->where('id_montir', $id_montir)
            ->update('montir', $inputan);

        $montir = $this->db->where('id_montir', $id_montir)
            ->get('montir')
            ->row_array();

        if ($montir) {
            $this->session->set_userdata("id_montir", $montir["id_montir"]);
            $this->session->set_userdata("email", $montir["email_montir"]);
            $this->session->set_userdata("nama", $montir["nama_montir"]);
        }
    }



}
