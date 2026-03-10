<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../../backend/conexao/conexao.php';

// ======== FILTRO =========
$filtro = $_GET['filtro'] ?? '';
$termo = trim($_GET['termo'] ?? '');

try {

  // ======== SQL BASE =========
  $sql = "
    SELECT 
      v.cd_placa,
      v.cd_veiculo,
      v.nm_veiculo,
      v.vl_veiculo,
      v.vendido,
      c.nm_cor,
      m.nm_modelo,
      f.nm_fabricante,
      GROUP_CONCAT(a.ds_acessorio SEPARATOR ', ') AS acessorios

    FROM tb_veiculos v

    JOIN tb_cor c 
      ON v.tb_cor_cd_cor = c.cd_cor

    JOIN tb_modelos m 
      ON v.tb_modelos_cd_modelo = m.cd_modelo

    JOIN tb_fabricantes f 
      ON v.tb_fabricantes_cd_fabricante = f.cd_fabricante

    LEFT JOIN tb_veiculos_has_tb_acessorios va
      ON va.tb_veiculos_cd_veiculo = v.cd_veiculo
      
    LEFT JOIN tb_acessorios a
      ON a.cd_acessorio = va.tb_acessorios_cd_acessorio

    WHERE 1
  ";

  // ======== FILTROS =========
  if ($termo !== '') {
    switch ($filtro) {
      case 'nome':
        $sql .= " AND v.nm_veiculo LIKE :termo";
        break;

      case 'fabricante':
        $sql .= " AND f.nm_fabricante LIKE :termo";
        break;

      case 'modelo':
        $sql .= " AND m.nm_modelo LIKE :termo";
        break;

      case 'cor':
        $sql .= " AND c.nm_cor LIKE :termo";
        break;

      case 'status':
        if (strtolower($termo) === 'vendido') {
          $sql .= " AND v.vendido = 'S'";
        } elseif (strtolower($termo) === 'disponível' || strtolower($termo) === 'disponivel') {
          $sql .= " AND v.vendido = 'N'";
        }
        break;
    }
  }

  // ======== GROUP BY / ORDER =========
  $sql .= "
    GROUP BY v.cd_veiculo
    ORDER BY v.nm_veiculo ASC
  ";

  // ======== EXECUÇÃO =========
  $stmt = $pdo->prepare($sql);

  if ($termo !== '' && $filtro !== 'status') {
    $stmt->bindValue(':termo', "%$termo%", PDO::PARAM_STR);
  }

  $stmt->execute();
  $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
  die("Erro ao buscar veículos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Veículos</title>
  <link rel="stylesheet" href="../../styles/veiculo-lista.css">
</head>

<body>
  <!-- ===== NAVBAR ===== -->
  <header>
    <section>
      <nav>
        <ul>
          <li><a href="../../pages/index/index.html">Home</a></li>
          <div class="navbar">
            <div class="dropdown">
              <button class="dropbtn">Cadastros</button>
              <div class="dropdown-content">
                <a href="../../pages/cadastro/modelo.html">Modelo</a>
                <a href="../../pages/cadastro/fabricantes.html">Fabricantes</a>
                <a href="../../pages/cadastro/cores.html">Cores</a>
                <a href="../../pages/cadastro/acessorios.html">Acessórios</a>
                <a href="../../pages/cadastro/edeex.php">Edição</a>
              </div>
            </div>
          </div>
          <li><a href="../../pages/cadastro/veiculo.php">Veículos</a></li>
          <li><a href="../../pages/cadastro/listagem.php">Listagem</a></li>
        </ul>
      </nav>
    </section>
  </header>

  <!-- ===== CONTEÚDO PRINCIPAL ===== -->
  <main>
    <section class="section-table">
      <h2>Lista de Veículos Cadastrados</h2>

      <!-- ===== FILTRO ===== -->
      <form class="filtro-container" method="GET" action="">
        <select name="filtro" required>
          <option value="">Filtrar por...</option>
          <option value="nome" <?= $filtro === 'nome' ? 'selected' : '' ?>>Nome</option>
          <option value="fabricante" <?= $filtro === 'fabricante' ? 'selected' : '' ?>>Fabricante</option>
          <option value="modelo" <?= $filtro === 'modelo' ? 'selected' : '' ?>>Modelo</option>
          <option value="cor" <?= $filtro === 'cor' ? 'selected' : '' ?>>Cor</option>
          <option value="status" <?= $filtro === 'status' ? 'selected' : '' ?>>Status</option>
        </select>

        <input type="text" name="termo" placeholder="Digite o termo..." value="<?= htmlspecialchars($termo) ?>">
        <button type="submit">Filtrar</button>
        <a href="listagem.php" class="limpar-filtro">Limpar</a>
      </form>

      <?php if (empty($veiculos)): ?>
        <p class="sem-veiculos">Nenhum veículo encontrado com os critérios informados.</p>

      <?php else: ?>
        <div class="tabela-container">
          <table>
            <thead>
              <tr>
                <th>Placa</th>
                <th>Nome</th>
                <th>Fabricante</th>
                <th>Modelo</th>
                <th>Cor</th>
                <th>Valor (R$)</th>
                <th>Status</th>
                <th>Acessórios</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($veiculos as $v): ?>
                <tr class="<?= $v['vendido'] === 'S' ? 'vendido' : '' ?>">
                  <td><?= htmlspecialchars($v['cd_placa']) ?></td>
                  <td><?= htmlspecialchars($v['nm_veiculo']) ?></td>
                  <td><?= htmlspecialchars($v['nm_fabricante']) ?></td>
                  <td><?= htmlspecialchars($v['nm_modelo']) ?></td>
                  <td><?= htmlspecialchars($v['nm_cor']) ?></td>
                  <td>R$ <?= number_format($v['vl_veiculo'], 2, ',', '.') ?></td>
                  <td><?= $v['vendido'] === 'S' ? 'Vendido' : 'Disponível' ?></td>
                  <td><?= $v['acessorios'] ?: '—' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-about">
        <h3>Premium<span>Car</span></h3>
        <p>Construindo soluções digitais que transformam ideias em realidade.</p>
      </div>

      <div class="footer-links">
        <h4>Links úteis</h4>
        <ul>
          <li><a href="../../pages/index/index.html">Início</a></li>
          <li><a href="../../pages/cadastro/cadastro.html">Cadastro</a></li>
          <li><a href="../../pages/cadastro/veiculo.php">Veículos</a></li>
          <li><a href="../../pages/listagem/listagem.html">Listagem</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 PremiumCar. Todos os direitos reservados.</p>
    </div>
  </footer>
</body>
</html>
