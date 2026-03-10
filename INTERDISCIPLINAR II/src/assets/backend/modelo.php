<?php
ob_start(); // Evita erro de headers já enviados

// ===== CONFIGURAÇÃO DO BANCO =====
$host = "127.0.0.1";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; // verifique se essa é a senha correta

try {
    // Conexão PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se o formulário foi enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Captura os dados do formulário
        $nome = trim($_POST['nome'] ?? '');
        $dtModelo = trim($_POST['dtModelo'] ?? '');
        $combustivel = trim($_POST['combustivel'] ?? '');
        $motor = trim($_POST['motor'] ?? '');

        // Valida campos obrigatórios
        if (!empty($nome) && !empty($dtModelo)) {

            // Query para inserir no banco
            $sql = "INSERT INTO tb_modelos(nm_modelo, dt_modelo, ds_combustivel, ds_motor)
                    VALUES (:nome, :dtModelo, :combustivel, :motor)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':dtModelo' => $dtModelo,
                ':combustivel' => $combustivel,
                ':motor' => $motor
            ]);

            header("Location: ../pages/cadastro/modelo.html");
            exit;


        } else {
            echo "⚠️ Por favor, preencha os campos obrigatórios (Nome e Data do Modelo).";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erro de conexão ou execução: " . $e->getMessage();
}

ob_end_flush(); // Finaliza o buffer
?>