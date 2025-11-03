<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello extends CI_Controller
{

    public function index()
    {
        echo "Helo, perkenalkan nama saya firda";
    }

    public function helo_2310020063()
    {
        $this->load->model('Hello_model');
        $data = $this->Hello_model->helo_nim();
        echo $data; //echo untuk menampilkan data
    }

    public function hello_view()
    {
        $this->load->view('hello_view');
    }

    public function hello_mvc()
    {
        $this->load->model('Hello_model');
        $data['mvc'] = $this->Hello_model->hello_mvc();
        $data['kelas'] = $this->Hello_model->kelas();
        $this->load->view('hello_view', $data);
    }
}
