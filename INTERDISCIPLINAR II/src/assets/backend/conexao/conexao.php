<?php
$host = "localhost";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; // sua senha

try {
    // Cria conexão usando PDO
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cria um alias para compatibilidade com código antigo
    $conexao = $pdo;

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>
