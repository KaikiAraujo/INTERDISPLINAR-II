<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * excluirVeiculo.php
 * - aceita POST com cd_veiculo OU placa
 * - impede exclusão se vendido = 'S'
 * - remove relações em tb_veiculos_has_tb_acessorios antes de deletar
 * - usa transação PDO
 */

// --- inclui conexão (ajuste se necessário) ---
$paths = [
    __DIR__ . '/conexao/conexao.php',        // backend/conexao/conexao.php
    __DIR__ . '/conexao.php',                // backend/conexao.php
    __DIR__ . '/../backend/conexao/conexao.php',
    __DIR__ . '/../backend/conexao.php',
    __DIR__ . '/../conexao/conexao.php'
];

$included = false;
foreach ($paths as $p) {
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

// Só POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Método não permitido. Use POST.");
}

// aceita cd_veiculo ou placa
$cd_veiculo = !empty($_POST['cd_veiculo']) ? trim($_POST['cd_veiculo']) : null;
$placa = !empty($_POST['placa']) ? trim($_POST['placa']) : null;

if (empty($cd_veiculo) && empty($placa)) {
    echo "<script>alert('Selecione um veículo (cd_veiculo ou placa).'); history.back();</script>";
    exit;
}

try {
    // se veio apenas placa, converte para id
    if (empty($cd_veiculo) && !empty($placa)) {
        $stmt = $pdo->prepare("SELECT cd_veiculo FROM tb_veiculos WHERE cd_placa = ?");
        $stmt->execute([$placa]);
        $cd_veiculo = $stmt->fetchColumn();
        if (!$cd_veiculo) {
            echo "<script>alert('Veículo não encontrado para a placa informada.'); history.back();</script>";
            exit;
        }
    }

    // busca infos do veículo (inclui 'vendido' e nome)
    $stmt = $pdo->prepare("SELECT vendido, nm_veiculo FROM tb_veiculos WHERE cd_veiculo = ?");
    $stmt->execute([$cd_veiculo]);
    $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$veiculo) {
        echo "<script>alert('Veículo não encontrado.'); history.back();</script>";
        exit;
    }

    // impede exclusão se já vendido
    if (strtoupper($veiculo['vendido']) === 'S') {
        $nome = htmlspecialchars($veiculo['nm_veiculo'], ENT_QUOTES);
        echo "<script>alert('Não é possível excluir o veículo \"$nome\" pois ele já foi vendido.'); history.back();</script>";
        exit;
    }

    // tudo ok — faz transação: remove relações, depois o veículo
    $pdo->beginTransaction();

    // remove relações com acessórios (se houver)
    $stmtDelRel = $pdo->prepare("
        DELETE FROM tb_veiculos_has_tb_acessorios
        WHERE tb_veiculos_cd_veiculo = ?
    ");
    $stmtDelRel->execute([$cd_veiculo]);

    // remove o veículo
    $stmtDel = $pdo->prepare("DELETE FROM tb_veiculos WHERE cd_veiculo = ?");
    $stmtDel->execute([$cd_veiculo]);

    $deletedRows = $stmtDel->rowCount();

    $pdo->commit();

    if ($deletedRows > 0) {
        echo "<script>alert('Veículo excluído com sucesso!'); window.location.href='../pages/cadastro/veiculo.php';</script>";
    } else {
        echo "<script>alert('Nenhum veículo foi excluído. Verifique os dados.'); history.back();</script>";
    }
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    // não exibir detalhes sensíveis em produção
    die("Erro ao excluir veículo: " . $e->getMessage());
}
?>
