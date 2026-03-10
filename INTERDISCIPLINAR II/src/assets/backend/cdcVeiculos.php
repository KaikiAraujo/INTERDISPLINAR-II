<?php

// ===== CONFIGURAÇÃO DO BANCO =====
$host = "localhost";
$port = 3306;
$dbname = "revendedora_bd";
$user = "root";
$password = "123456789"; /// verifique se esta é a senha correta

try {
    // Cria a conexão PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $password);

    // Define o modo de erro para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se o formulário foi enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Captura e limpa os dados do formulário
        $nome = trim($_POST['nome'] ?? '');
        $cnpj = trim($_POST['CNPJ'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        // Verifica campos obrigatórios
        if (!empty($nome) && !empty($cnpj)) {

            // Insere no banco
            $sql = "INSERT INTO tb_fabricantes (nm_fabricante, cd_cnpj, ds_email, tel_fabricante)
                    VALUES (:nome, :cnpj, :email, :telefone)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':cnpj' => $cnpj,
                ':email' => $email,
                ':telefone' => $telefone
            ]);

            // Redireciona para a página de fabricantes
           header("Location: ../pages/cadastro/fabricantes.html");
            exit;

        } else {
            echo "⚠️ Por favor, preencha todos os campos obrigatórios (Nome e CNPJ).";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erro de conexão ou execução: " . $e->getMessage();
}
?>
