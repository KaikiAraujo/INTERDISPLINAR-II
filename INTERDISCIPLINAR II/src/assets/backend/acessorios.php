<?php
// ===== CONFIGURAÇÃO DO BANCO =====
$host = "127.0.0.1";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; // ajuste conforme sua senha

try {
    // Cria a conexão PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $password);

    // Define o modo de erro para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se o formulário foi enviado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Captura os dados do formulário
        $nomeAcessorio = trim($_POST['nomeAcessorio'] ?? '');
        $valorAcessorio = trim($_POST['valorAcessorio'] ?? '');

        // Valida os campos obrigatórios
        if (!empty($nomeAcessorio) && !empty($valorAcessorio)) {

            // Prepara a query de inserção
            $sql = "INSERT INTO tb_acessorios (ds_acessorio, vl_acessorio) 
                    VALUES (:nome, :valor)";
            $stmt = $pdo->prepare($sql);

            // Executa a query
            $stmt->execute([
                ':nome' => $nomeAcessorio,
                ':valor' => $valorAcessorio
            ]);

            // Redireciona para a mesma página com sucesso
            header("Location: ../pages/cadastro/acessorios.html");
            exit;

        } else {
            echo "⚠️ Por favor, preencha todos os campos obrigatórios.";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erro de conexão ou execução: " . $e->getMessage();
}
