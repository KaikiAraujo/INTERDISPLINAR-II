<?php


// Consulta os veículos com seus relacionamentos
$sql = "
SELECT v.placa, v.ano, v.valor, v.vendido,
       m.nm_modelo AS modelo,
       f.nm_fabricante AS fabricante,
       c.nm_cor AS cor,
       GROUP_CONCAT(a.nm_acessorio SEPARATOR ', ') AS acessorios
FROM tb_veiculos v
JOIN tb_modelo m ON v.idModelo = m.cd_modelo
JOIN tb_fabricantes f ON v.idFabricante = f.cd_fabricante
JOIN tb_cores c ON v.idCor = c.cd_cor
LEFT JOIN tb_veiculo_acessorios va ON v.cd_veiculo = va.idVeiculo
LEFT JOIN tb_acessorios a ON va.idAcessorio = a.cd_acessorio
GROUP BY v.cd_veiculo
ORDER BY v.ano DESC
";

$result = $conn->query($sql);
?>