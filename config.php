<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

$host = "localhost";
$port = "5432";
$dbname = "sistema_rh";
$user = "postgres";
$password = "123456";

if (!function_exists('pg_connect')) {
    die("Erro: extensão pgsql do PHP não está habilitada.");
}

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Erro na conexão com o banco de dados: " . pg_last_error());
}
?>