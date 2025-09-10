<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Muser');
    }

    public function index() {
        $total_users = $this->Muser->get_total_users();

        $data['total_users'] = $total_users;
        $this->load->view('users_view', $data);
    }
}