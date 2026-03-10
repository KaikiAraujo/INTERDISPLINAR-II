<?php
// recbeVeiculo.php — versão final com PDO e múltiplos acessórios
error_reporting(E_ALL);
ini_set('display_errors', 1);

// === Inclui o arquivo de conexão ===
require_once __DIR__ . '/conexao/conexao.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(500);
    die("Erro: conexão inválida. Verifique se conexao.php define corretamente \$pdo.");
}

// --- Só processa POST ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Método não permitido. Envie via POST.");
}

// --- Função auxiliar ---
function in($key)
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}

// === Recebe dados do formulário ===
$placaRaw = in('placa');
$placa = $placaRaw ? strtoupper($placaRaw) : null;
$ano = in('ano');
$valor = in('valor');
$vendido = in('vendido');

$modelo = in('modelo');
$fabricante = in('fabricante');
$cor = in('cor');
$acessorios = isset($_POST['idAcessorio']) ? $_POST['idAcessorio'] : [];

// === Validações básicas ===
if (!$placa || !$ano || !$valor || !$vendido) {
    http_response_code(400);
    die("Erro: campos obrigatórios ausentes (placa, ano, valor, vendido).");
}

try {
    $pdo->beginTransaction();

    // === 1) Fabricante (se veio novo do modal) ===
    if (empty($fabricante) && !empty(in('nomeFabricante'))) {
        $stmtF = $pdo->prepare("
            INSERT INTO tb_fabricantes (nm_fabricante, cd_cnpj, ds_email, tel_fabricante)
            VALUES (?, ?, ?, ?)
        ");
        $stmtF->execute([in('nomeFabricante'), in('CNPJ'), in('email'), in('telefone')]);
        $fabricante = $pdo->lastInsertId();
    } else {
        $fabricante = (int) $fabricante;
    }

    // === 2) Cor (se veio nova do modal) ===
    if (empty($cor) && !empty(in('nomeCor'))) {
        $stmtC = $pdo->prepare("INSERT INTO tb_cor (nm_cor) VALUES (?)");
        $stmtC->execute([in('nomeCor')]);
        $cor = $pdo->lastInsertId();
    } else {
        $cor = (int) $cor;
    }

    // === 3) Modelo (se veio novo do modal) ===
    if (empty($modelo) && !empty(in('nomeModelo'))) {
        $stmtM = $pdo->prepare("
            INSERT INTO tb_modelos (nm_modelo, dt_modelo, ds_motor, ds_combustivel, tb_fabricantes_cd_fabricante)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtM->execute([
            in('nomeModelo'),
            in('dtModelo') ?: ($ano . '-01-01'),
            in('motor'),
            in('combustivel'),
            $fabricante
        ]);
        $modelo = $pdo->lastInsertId();
    } else {
        $modelo = (int) $modelo;
    }

    // === Busca nomes ===
    $stmt = $pdo->prepare("SELECT nm_modelo FROM tb_modelos WHERE cd_modelo = ?");
    $stmt->execute([$modelo]);
    $nm_modelo = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT nm_cor FROM tb_cor WHERE cd_cor = ?");
    $stmt->execute([$cor]);
    $nm_cor = $stmt->fetchColumn();

    $nomeVeiculo = $nm_modelo . ' ' . $nm_cor;

    // === Inserir veículo ===
    $sqlInsert = "
        INSERT INTO tb_veiculos 
        (nm_veiculo, cd_placa, tb_fabricantes_cd_fabricante, tb_cor_cd_cor, tb_modelos_cd_modelo, vl_veiculo, vendido)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ";
    $stmtIns = $pdo->prepare($sqlInsert);
    $stmtIns->execute([$nomeVeiculo, $placa, $fabricante, $cor, $modelo, $valor, $vendido]);
    $idVeiculo = $pdo->lastInsertId();

    // === Relacionar acessórios ===
    if (!empty($acessorios) && is_array($acessorios)) {
        foreach ($acessorios as $idAcc) {
            $idAcc = (int)$idAcc;
            if ($idAcc <= 0) continue;

            $stmtRel = $pdo->prepare("
                INSERT INTO tb_veiculos_has_tb_acessorios 
                (tb_veiculos_cd_veiculo, tb_acessorios_cd_acessorio)
                VALUES (?, ?)
            ");
            $stmtRel->execute([$idVeiculo, $idAcc]);
        }
    }

    $pdo->commit();
    header("Location: ../pages/cadastro/veiculo.php?msg=sucesso");
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    die("Erro ao processar requisição: " . $e->getMessage());
}
?>
