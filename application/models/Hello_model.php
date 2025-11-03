<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Model
{

    public function helo_nim()
    {
        return "Helo, perkenalkan nama saya firda NIM 2310020063";
    }

    public function hello_mvc()
    {
        return "ini menggunakan mvc buatan 2310020063";
    }

    public function kelas()
    {
        return "5B SI REG BJM";
    }
}
