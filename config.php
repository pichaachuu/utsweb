<?php
$host = "localhost";
$port = "5432";
$dbname = "visit_banyuwangi";
$user = "postgres";
$password = "picha1234";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die('Koneksi gagal: ' . pg_last_error());
}

pg_set_client_encoding($conn, 'UTF8');
?>