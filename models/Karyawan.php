<?php

require_once('config/database.php');

class Karyawan
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAllKaryawan()
    {
        $query = "SELECT DISTINCT
        k.id_karyawan,
        k.nama_karyawan,
        k.tanggal_lahir,
        j.nama_jabatan,
        c.nama_kota
        FROM karyawan k
        JOIN jabatan j ON j.id_jabatan = k.id_jabatan
        JOIN kota c ON c.id_kota = k.id_kota
        ORDER BY k.id_karyawan";
        $result = pg_query($this->db, $query);

        return pg_fetch_all($result);
    }

    public function findKaryawanById($id)
    {
        $query = "SELECT DISTINCT
        id_karyawan,
        nama_karyawan,
        tanggal_lahir,
        id_jabatan,
        id_kota
        FROM karyawan
        WHERE id_karyawan = $id";
        $result = pg_query($this->db, $query);

        return pg_fetch_assoc($result);
    }

    public function insertKaryawan($nama, $tanggal_lahir, $id_jabatan, $id_kota)
    {
        $query = "INSERT INTO karyawan (nama_karyawan, tanggal_lahir, id_jabatan, id_kota)
                    VALUES ($1, $2, $3, $4)";

        return pg_query_params($this->db, $query, [
            $nama,
            $tanggal_lahir,
            $id_jabatan,
            $id_kota
        ]);
    }

    public function updateKaryawan($req)
    {
        $query = "UPDATE karyawan
        SET
            nama_karyawan  = $1,
            tanggal_lahir  = $2,
            id_jabatan     = $3,
            id_kota        = $4
        WHERE id_karyawan = $5";

        return pg_query_params($this->db, $query, [
            $req['nama_karyawan'],
            $req['tanggal_lahir'],
            $req['id_jabatan'],
            $req['id_kota'],
            $req['id'],
        ]);
    }

    public function deleteKaryawan($id_karyawan)
    {
        $query = "DELETE FROM karyawan WHERE id_karyawan = $id_karyawan";

        return pg_query($this->db, $query);
    }
}
