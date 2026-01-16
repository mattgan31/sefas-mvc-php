<?php

class Database
{
    private static $conn = null;

    public static function connect()
    {
        if (self::$conn === null) {

            $host = "localhost";
            $port = "5432";
            $dbname = "sefas_test";
            $user = "postgres";
            $password = "password123";

            $string_conn = "host=$host port=$port dbname=$dbname user=$user password=$password";
            self::$conn = pg_connect($string_conn);

            if (!self::$conn) {
                die("koneksi gagal");
            }
        }

        return self::$conn;
    }
}
