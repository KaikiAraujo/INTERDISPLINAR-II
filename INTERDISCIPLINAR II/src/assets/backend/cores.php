<?php
// ===== CONFIGURAÇÃO DO BANCO =====
$host = "localhost";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; //// ajuste conforme sua senha

try {
    // Cria a conexão PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $password);

    // Define o modo de erro para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se o formulário foi enviado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Captura o campo do formulário
        $nmCor = trim($_POST['nmCor'] ?? '');

        // Valida campo obrigatório
        if (!empty($nmCor)) {

            // Prepara a query de inserção
            $sql = "INSERT INTO tb_cor (nm_cor) VALUES (:nmCor)";
            $stmt = $pdo->prepare($sql);

            // Executa a query
            $stmt->execute([
                ':nmCor' => $nmCor
            ]);

            // Redireciona para o formulário com parâmetro de sucesso
            header("Location: ../pages/cadastro/cores.html");
            exit;

        } else {
            echo "⚠️ Por favor, preencha o campo Cor.";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erro de conexão ou execução: " . $e->getMessage();
}
