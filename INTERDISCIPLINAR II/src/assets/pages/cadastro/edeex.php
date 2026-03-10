<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../../backend/conexao/conexao.php';

try {
  $stmt = $pdo->query("SELECT cd_placa, nm_veiculo, vl_veiculo, vendido FROM tb_veiculos ORDER BY nm_veiculo ASC");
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
  <link rel="stylesheet" href="../../styles/gerenciar-veiculos.css">
  <title>Gerenciar Veículos</title>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <header>
    <section>
      <nav>
        <ul>
          <li><a href="../../pages/index/index.html">Home</a></li>
          <li>
            <div class="navbar">
              <div class="dropdown">
                <button class="dropbtn">Cadastros
                  <i class="fa fa-caret-down"></i>
                </button>
                <div class="dropdown-content">
                  <a href="../../pages/cadastro/fabricantes.html">Fabricantes</a>
                  <a href="../../pages/cadastro/cores.html">Cores</a>
                  <a href="../../pages/cadastro/acessorios.html">Acessórios</a>
                </div>
              </div>
            </div>
          </li>
          <li><a href="../../pages/cadastro/veiculo.php">Veículos</a></li>
          <li><a href="../../pages/cadastro/listagem.php">Listagem</a></li>
        </ul>
      </nav>
    </section>
  </header>

  <main>
    <section class="section-table">
      <h2>Editar Veículo</h2>
      <form action="../../backend/edicao.php" method="post">
        <div class="form-linha">
          <div class="form-grupo">
            <label for="placa">Selecione o Veículo:</label>
            <select name="placa" id="placa" required>
              <option value="">Selecione...</option>
              <?php foreach ($veiculos as $v): ?>
                <option value="<?= htmlspecialchars($v['cd_placa']) ?>">
                  <?= htmlspecialchars($v['nm_veiculo']) ?> — Placa: <?= htmlspecialchars($v['cd_placa']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-linha">
          <div class="form-grupo">
            <label for="valor">Novo Valor (R$):</label>
            <input type="number" step="0.01" id="valor" name="valor" required>
          </div>

          <div class="form-grupo">
            <label for="vendido">Vendido:</label>
            <select name="vendido" id="vendido" required>
              <option value="">Selecione</option>
              <option value="N">Não</option>
              <option value="S">Sim</option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn-editar">Salvar Alterações</button>
      </form>
    </section>

    <hr>

    <section>
      <h2>Excluir Veículo</h2>
      <form action="../../backend/exclusao.php" method="post" onsubmit="return confirm('Tem certeza que deseja excluir este veículo?');">
        <div class="form-linha">
          <div class="form-grupo">
            <label for="placaExcluir">Selecione o Veículo:</label>
            <select name="placa" id="placaExcluir" required>
              <option value="">Selecione...</option>
              <?php foreach ($veiculos as $v): ?>
                <option value="<?= htmlspecialchars($v['cd_placa']) ?>">
                  <?= htmlspecialchars($v['nm_veiculo']) ?> — Placa: <?= htmlspecialchars($v['cd_placa']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <button type="submit" class="btn-excluir">Excluir</button>
      </form>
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
