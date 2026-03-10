<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== CONEXÃO COM O BANCO =====
$host = "localhost";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; 

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// ===== SELECT MODELOS =====
try {
    $stmt = $pdo->query("SELECT cd_modelo, nm_modelo FROM tb_modelos ORDER BY nm_modelo");
    $modelos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $modelos = [];
}

// ===== SELECT FABRICANTES =====
try {
    $stmt = $pdo->query("SELECT cd_fabricante, nm_fabricante FROM tb_fabricantes ORDER BY nm_fabricante");
    $fabricantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $fabricantes = [];
}

// ===== SELECT CORES =====
try {
    $stmt = $pdo->query("SELECT cd_cor, nm_cor FROM tb_cor ORDER BY nm_cor");
    $cores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $cores = [];
}

// ===== SELECT ACESSÓRIOS =====
$acessorios = $pdo->query("
    SELECT cd_acessorio, ds_acessorio 
    FROM tb_acessorios 
    ORDER BY ds_acessorio
")->fetchAll(PDO::FETCH_ASSOC);

// ===== SELECT ANOS DOS MODELOS =====
try {
    $stmt = $pdo->query("SELECT DISTINCT dt_modelo FROM tb_modelos ORDER BY dt_modelo DESC");
    $anos_modelos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $anos_modelos = [];
}
?>
