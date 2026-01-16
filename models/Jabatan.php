<?php

require_once('config/database.php');

class Jabatan
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAllJabatan()
    {
        $query = "SELECT * FROM jabatan";
        $result = pg_query($this->db, $query);

        return pg_fetch_all($result);
    }
}
