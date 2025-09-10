<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Muser extends CI_Model {
    public function get_total_users() {
        return $this->db->count_all('pelanggan');
    }
}