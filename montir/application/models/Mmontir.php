<?php
class Mmontir extends CI_Model
{

    function login($inputan)
    {
        $email = $inputan['email_montir'];
        $password = sha1($inputan['password_montir']);
        $this->db->where('email_montir', $email);
        $this->db->where('password_montir', $password);
        $q = $this->db->get('montir');
        $cekmontir = $q->row_array();

        // Debugging untuk memastikan query
        log_message('debug', 'Hasil query login montir: ' . json_encode($cekmontir));

        if (!empty($cekmontir)) {
            $this->session->set_userdata("id_montir", $cekmontir["id_montir"]);
            $this->session->set_userdata("email_montir", $cekmontir["email_montir"]);
            $this->session->set_userdata("nama_montir", $cekmontir["nama_montir"]);
            $this->session->set_userdata('role', 'montir');

            return "ada";
        } else {
            return "gak ada";
        }
    }

    function ubah($inputan, $id_montir)
    {
        if (!empty($inputan["password_montir"])) {
            $inputan['password_montir'] = sha1($inputan['password_montir']);
        } else {
            unset($inputan['password_montir']);
        }

        $this->db->where('id_montir', $id_montir);
        $this->db->update('montir', $inputan);

        //dapatkan data yang baru
        $this->db->where('id_montir', $id_montir);
        $q = $this->db->get('montir');
        $cekmontir = $q->row_array();

        //buat tiket baru
        $this->session->set_userdata("id_montir", $cekmontir["id_montir"]);
        $this->session->set_userdata("email_montir", $cekmontir["email_montir"]);
        $this->session->set_userdata("nama_montir", $cekmontir["nama_montir"]);
    }

   

}
