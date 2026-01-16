<?php

require_once('models/Karyawan.php');
require_once('models/Jabatan.php');
require_once('models/Kota.php');

class KaryawanController
{
    private $karyawan_model;
    private $jabatan_model;
    private $kota_model;

    public function __construct()
    {
        $this->karyawan_model = new Karyawan();
        $this->jabatan_model  = new Jabatan();
        $this->kota_model     = new Kota();
    }
    public function index()
    {
        $karyawan = $this->karyawan_model->getAllKaryawan();

        require 'views/karyawan/index.php';
    }

    public function create()
    {

        $jabatan = $this->jabatan_model->getAllJabatan();
        $kota = $this->kota_model->getAllKota();

        require 'views/karyawan/create.php';
    }

    public function store()
    {
        $nama = $_POST['nama_karyawan'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $id_jabatan = $_POST['id_jabatan'] ?? '';
        $id_kota = $_POST['id_kota'] ?? '';

        if (!$nama || !$id_jabatan || !$id_kota || !$tanggal_lahir) {
            die("Semua field wajib diisi");
        }

        $this->karyawan_model->insertKaryawan($nama, $tanggal_lahir, $id_jabatan, $id_kota);

        header("Location: index.php");
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        if (!$id) {
            die("ID tidak valid");
        }

        $karyawan = $this->karyawan_model->findKaryawanById($id);
        $jabatan  = $this->jabatan_model->getAllJabatan();
        $kota     = $this->kota_model->getAllKota();


        require 'views/karyawan/edit.php';
    }

    public function update()
    {
        $id = (int) $_POST['id'];

        $req = [
            'id' => $id,
            'nama_karyawan' => $_POST['nama_karyawan'],
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'id_jabatan' => $_POST['id_jabatan'],
            'id_kota' => $_POST['id_kota']
        ];

        $this->karyawan_model->updateKaryawan($req);

        header("Location: index.php");
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            die("ID tidak ditemukan");
        }

        $this->karyawan_model->deleteKaryawan($id);
        header("Location: index.php");
    }
}
