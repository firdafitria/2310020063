<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('prodi_view', $data);
    }

    public function tambah()
    {
        $this->load->view('prodi_tambah');
    }

    public function simpan()
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        ];

        $this->Prodi_model->simpan($data);
        redirect('prodi'); 
    }

    public function edit($id)
    {
        $where = array('id_prodi' => $id);
        $data['prodi'] = $this->Prodi_model->edit_data($where)->result();
        $this->load->view('prodi_edit', $data);
    }

    public function update()
    {
        $id = $this->input->post('id_prodi');
        $kode_prodi = $this->input->post('kode_prodi');
        $nama_prodi = $this->input->post('nama_prodi');

        $data = array(
            'kode_prodi' => $kode_prodi,
            'nama_prodi' => $nama_prodi
        );

        $where = array(
            'id_prodi' => $id
        );

        $this->Prodi_model->update_data($where, $data);
        redirect('prodi');
    }

    public function hapus($id)
    {
        $where = array('id_prodi' => $id);
        $this->Prodi_model->hapus_data($where);
        redirect('prodi');
    }
}