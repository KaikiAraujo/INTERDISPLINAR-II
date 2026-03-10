<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../backend/conexao/select.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Veículos</title>
  <link rel="stylesheet" href="../../styles/veiculo.css">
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
              <button class="dropbtn">Cadastros
                <i class="fa fa-caret-down"></i>
              </button>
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

  <!-- ===== FORMULÁRIO PRINCIPAL ===== -->
  <form action="../../backend/recbeVeiculo.php" method="post">
    <section class="form-section">
      <h2 class="titulo">Cadastro de Veículos</h2>

      <div class="form-linha">
        <div class="form-grupo">
          <label for="modelo">Modelo:</label>
          <div class="input-com-botao">
            <select name="modelo" id="modelo" required>
              <option value="">Selecione...</option>
              <?php foreach ($modelos as $mod): ?>
                <option value="<?= htmlspecialchars($mod['cd_modelo']) ?>">
                  <?= htmlspecialchars($mod['nm_modelo']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="button" class="abrirModal" data-modal="modalModelo">+</button>
          </div>
        </div>

        <div class="form-grupo">
          <label for="fabricante">Fabricante:</label>
          <div class="input-com-botao">
            <select name="fabricante" id="fabricante" required>
              <option value="">Selecione...</option>
              <?php foreach ($fabricantes as $fab): ?>
                <option value="<?= htmlspecialchars($fab['cd_fabricante']) ?>">
                  <?= htmlspecialchars($fab['nm_fabricante']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="button" class="abrirModal" data-modal="modalFabricante">+</button>
          </div>
        </div>
      </div>

      <div class="form-grupo">
        <label for="ano">Ano:</label>
        <div class="input-com-botao">
          <select name="ano" id="ano" required>
            <option value="">Selecione...</option>
            <?php foreach ($anos_modelos as $ano): ?>
              <option value="<?= htmlspecialchars($ano['dt_modelo']) ?>">
                <?= htmlspecialchars($ano['dt_modelo']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-grupo">
        <label for="cor">Cor:</label>
        <div class="input-com-botao">
          <select name="cor" id="cor" required>
            <option value="">Selecione...</option>
            <?php foreach ($cores as $cor): ?>
              <option value="<?= htmlspecialchars($cor['cd_cor']) ?>">
                <?= htmlspecialchars($cor['nm_cor']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="button" class="abrirModal" data-modal="modalCor">+</button>
        </div>
      </div>

      <div class="form-linha">
        <div class="form-grupo">
          <label for="placa">Placa:</label>
          <input type="text" id="placa" name="placa" maxlength="8" required placeholder="ABC1D23">
        </div>

        <div class="form-grupo">
          <label for="valor">Valor (R$):</label>
          <input type="number" id="valor" name="valor" min="0" step="0.01" required>
        </div>
      </div>

      <div class="form-linha">
        <div class="form-grupo">
          <label for="vendido">Vendido:</label>
          <select id="vendido" name="vendido" required>
            <option value="">Selecione</option>
            <option value="N">Não</option>
            <option value="S">Sim</option>
          </select>
        </div>
      </div>

    <!-- ===== ACESSÓRIOS COMO CHECKBOX ===== -->
<div class="form-grupo">
  <label>Acessórios:</label>
  <div class="checkbox-container">
    <?php foreach ($acessorios as $a): ?>
      <div class="checkbox-item">
        <input
          type="checkbox"
          id="acessorio_<?= htmlspecialchars($a['cd_acessorio']) ?>"
          name="idAcessorio[]"
          value="<?= htmlspecialchars($a['cd_acessorio']) ?>"
        >
        <label for="acessorio_<?= htmlspecialchars($a['cd_acessorio']) ?>">
          <?= htmlspecialchars($a['ds_acessorio']) ?>
        </label>
      </div>
    <?php endforeach; ?>
  </div>
</div>


      <!-- ===== BOTÕES ===== -->
      <div class="botoes">
        <button type="submit" class="botao-enviar">Cadastrar</button>
        <a href="../../pages/cadastro/edeex.php" class="btn-acao editar botao-enviar">Editar</a>
        <a href="../../pages/cadastro/edeex.php" class="btn-acao excluir botao-enviar">Excluir</a>
      </div>

    </section>
  </form>

  <!-- ===== MODAIS ===== -->

  <!-- Modal Modelo -->
  <div id="modalModelo" class="modal">
    <div class="modal-content">
      <button class="btn-fechar-x fecharModal">×</button>
      <form action="../../backend/modelo.php" method="post">
        <h2>Cadastro de Modelo</h2>

        <label for="nomeModelo">Nome:</label>
        <input type="text" id="nomeModelo" name="nome" required>

        <label for="dtModelo">Data do modelo:</label>
        <input type="date" id="dtModelo" name="dtModelo" required>

        <label for="combustivel">Combustível:</label>
        <input type="text" id="combustivel" name="combustivel">

        <label for="motor">Motor:</label>
        <input type="text" id="motor" name="motor">

        <button type="submit">Salvar</button>
      </form>
    </div>
  </div>

  <!-- Modal Fabricante -->
  <div id="modalFabricante" class="modal">
    <div class="modal-content">
      <button class="btn-fechar-x fecharModal">×</button>
      <form action="../../backend/cdcVeiculos.php" method="post">
        <h2>Cadastro de Fabricante</h2>

        <label for="nomeFabricante">Nome:</label>
        <input type="text" id="nomeFabricante" name="nome" required>

        <label for="cnpj">CNPJ:</label>
        <input type="text" id="cnpj" name="CNPJ" maxlength="18" placeholder="00.000.000/0000-00">

        <label for="emailFabricante">Email:</label>
        <input type="email" id="emailFabricante" name="email">

        <label for="telefoneFabricante">Telefone:</label>
        <input type="tel" id="telefoneFabricante" name="telefone">

        <button type="submit">Salvar</button>
      </form>
    </div>
  </div>

  <!-- Modal Cor -->
  <div id="modalCor" class="modal">
    <div class="modal-content">
      <button class="btn-fechar-x fecharModal">×</button>
      <form action="../../backend/cores.php" method="post">
        <h2>Cadastro de Cor</h2>

        <label for="nomeCor">Cor:</label>
        <input type="text" id="nomeCor" name="nomeCor" required>

        <button type="submit">Salvar</button>
      </form>
    </div>
  </div>

  <!-- Modal Acessórios -->
  <div id="modalAcessorios" class="modal">
    <div class="modal-content">
      <button class="btn-fechar-x fecharModal">×</button>
      <form action="../../backend/acessorios.php" method="post">
        <h2>Cadastro de Acessórios</h2>

        <label for="nomeAcessorio">Nome do Acessório:</label>
        <input type="text" id="nomeAcessorio" name="nomeAcessorio" required>

        <label for="valorAcessorio">Valor (R$):</label>
        <input type="number" id="valorAcessorio" name="valorAcessorio" step="0.01" required>

        <button type="submit">Salvar</button>
      </form>
    </div>
  </div>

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
          <li><a href="../../pages/listagem/lisatagem.html">Listagem</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 PremiumCar. Todos os direitos reservados.</p>
    </div>
  </footer>

  <script src="../../script/modal.js"></script>
</body>

</html>
