<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mpesan extends CI_Model
{

    public function kirim_pesan($inputan)
    {
        $data = [
            'id_pelanggan' => $inputan['id_pelanggan'],
            'id_montir' => $this->session->userdata('id_montir'),
            'pesan' => $inputan['pesan']
        ];

        return $this->db->insert('pesan', $data);
    }


    public function getMessages($id_pelanggan, $id_montir)
    {
        $this->db->select('pesan, id_montir, id_pelanggan');
        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->where('id_montir', $id_montir);

        // Log query untuk debugging
        log_message('debug', 'Query: ' . $this->db->get_compiled_select('pesan'));

        return $this->db->get('pesan')->result_array();
    }
}
