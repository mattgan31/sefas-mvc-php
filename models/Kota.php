<?php

require_once('config/database.php');

class Kota
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAllKota()
    {
        $query = "SELECT * FROM kota";
        $result = pg_query($this->db, $query);

        return pg_fetch_all($result);
    }
}
