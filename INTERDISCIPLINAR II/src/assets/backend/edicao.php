<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// tenta incluir conexao por caminhos prováveis
$possible = [
    __DIR__ . '/conexao/conexao.php',        // backend/conexao/conexao.php
    __DIR__ . '/conexao.php',                // backend/conexao.php
    __DIR__ . '/../backend/conexao/conexao.php',
    __DIR__ . '/../backend/conexao.php',
    __DIR__ . '/../conexao/conexao.php'
];

$included = false;
foreach ($possible as $p) {
    if (file_exists($p)) {
        require_once $p;
        $included = true;
        break;
    }
}
if (!$included || !isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(500);
    die("Erro: conexão com o banco não encontrada. Verifique o caminho do conexao.php");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Método não permitido.");
}

// Pega valores do POST
$cd_veiculo = !empty($_POST['cd_veiculo']) ? trim($_POST['cd_veiculo']) : null;
$placa = !empty($_POST['placa']) ? trim($_POST['placa']) : null;
$valor_raw = $_POST['valor'] ?? null;
$vendido_raw = $_POST['vendido'] ?? null;

// valida básico
if (($cd_veiculo === null) && ($placa === null)) {
    echo "<script>alert('Informe o veículo (cd_veiculo ou placa).'); history.back();</script>";
    exit;
}
if ($valor_raw === null || $valor_raw === '') {
    echo "<script>alert('Informe o valor do veículo.'); history.back();</script>";
    exit;
}
if ($vendido_raw === null || $vendido_raw === '') {
    echo "<script>alert('Informe o campo vendido.'); history.back();</script>";
    exit;
}

// sanitize/format
$valor = str_replace(',', '.', $valor_raw); // aceita 1.234,56 ou 1234.56
$valor = (float) $valor;
$vendido = strtoupper(trim($vendido_raw));
if ($vendido !== 'S' && $vendido !== 'N') {
    // aceita apenas S ou N
    $vendido = ($vendido_raw == '1' ? 'S' : ($vendido_raw == '0' ? 'N' : $vendido));
    if ($vendido !== 'S' && $vendido !== 'N') {
        echo "<script>alert('Valor inválido para vendido. Use S ou N.'); history.back();</script>";
        exit;
    }
}

try {
    // Se só veio a placa, converte para cd_veiculo
    if (empty($cd_veiculo) && !empty($placa)) {
        $stmt = $pdo->prepare("SELECT cd_veiculo FROM tb_veiculos WHERE cd_placa = ?");
        $stmt->execute([$placa]);
        $cd_veiculo = $stmt->fetchColumn();
        if (!$cd_veiculo) {
            echo "<script>alert('Veículo não encontrado para a placa informada.'); history.back();</script>";
            exit;
        }
    }

    // Atualiza coluna correta: vl_veiculo
    $stmt = $pdo->prepare("UPDATE tb_veiculos SET vl_veiculo = :valor, vendido = :vendido WHERE cd_veiculo = :id");
    $stmt->execute([
        ':valor' => $valor,
        ':vendido' => $vendido,
        ':id' => $cd_veiculo
    ]);

    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Veículo atualizado com sucesso!'); window.location.href='../pages/cadastro/veiculo.php';</script>";
    } else {
        echo "<script>alert('Nenhuma alteração realizada (verifique os dados).'); window.location.href='../pages/cadastro/veiculo.php';</script>";
    }
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    die("Erro ao atualizar veículo: " . $e->getMessage());
}
