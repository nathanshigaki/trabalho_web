<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'tormenta20_db';

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

// AQUI: Defina a URL base do seu projeto
define('BASE_URL', '/trabalho_web');
?>