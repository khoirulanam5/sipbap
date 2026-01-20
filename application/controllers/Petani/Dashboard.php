<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        isPetani();
    }

    public function index() {
        $data['title'] = 'Dashboard';

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/petani/dashboard/index', $data);
        $this->load->view('layouts/footer');
    }
}