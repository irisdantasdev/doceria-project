<?php
require_once '../../config.php';

$venda_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$venda_id)
  die('<p style="font-family:sans-serif;text-align:center;margin-top:40px;">Venda não encontrada.</p>');

$pdo = conectar();

$stmtVenda = $pdo->prepare("SELECT * FROM vendas WHERE id = ?");
$stmtVenda->execute([$venda_id]);
$venda = $stmtVenda->fetch();
if (!$venda)
  die('<p style="font-family:sans-serif;text-align:center;margin-top:40px;">Venda não encontrada.</p>');

$stmtItens = $pdo->prepare("SELECT * FROM itens_venda WHERE venda_id = ?");
$stmtItens->execute([$venda_id]);
$itens = $stmtItens->fetchAll();

$data_formatada = date('d/m/Y H:i', strtotime($venda['data_venda']));
$numero_nota = str_pad($venda_id, 6, '0', STR_PAD_LEFT);

$labels_pagamento = [
  'credito' => 'Cartão de Crédito',
  'pix' => 'Pix',
  'dinheiro' => 'Dinheiro',
  'nao_informado' => 'Não informado',
];
$label_pag = $labels_pagamento[$venda['pagamento']] ?? $venda['pagamento'];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Nota de Compra #<?php echo $numero_nota; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/global.css" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Courier New', Courier, monospace;
      background: #f6f5fa;
      display: flex;
      justify-content: center;
      padding: 30px 16px;
    }

    .nota {
      background: #fff;
      width: 340px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(74, 43, 88, 0.12);
      overflow: hidden;
    }

    .nota-header {
      background: #4a2b58;
      color: #fff;
      text-align: center;
      padding: 20px 16px;
    }

    .nota-header .loja {
      font-family: 'Poppins', sans-serif;
      font-size: 20px;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .nota-header .subtitulo {
      font-size: 11px;
      opacity: 0.8;
      margin-top: 2px;
    }

    .nota-header .numero {
      font-family: 'Poppins', sans-serif;
      font-size: 12px;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      padding: 4px 12px;
      display: inline-block;
      margin-top: 10px;
    }

    .nota-body {
      padding: 16px;
    }

    .info-linha {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: #555;
      margin-bottom: 4px;
    }

    .divider {
      border: none;
      border-top: 1px dashed #cbb4e6;
      margin: 12px 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
    }

    thead th {
      color: #4a2b58;
      font-family: 'Poppins', sans-serif;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      padding: 4px 0;
      border-bottom: 1px solid #e1daf2;
    }

    tbody td {
      padding: 6px 0;
      border-bottom: 1px solid #f3eff9;
      color: #333;
    }

    td:nth-child(2),
    th:nth-child(2) {
      text-align: center;
    }

    td:nth-child(3),
    th:nth-child(3) {
      text-align: right;
    }

    td:nth-child(4),
    th:nth-child(4) {
      text-align: right;
    }

    .total-bloco {
      margin-top: 12px;
    }

    .total-linha {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      margin-bottom: 4px;
      color: #555;
    }

    .total-linha.destaque {
      font-family: 'Poppins', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: #4a2b58;
      margin-top: 8px;
    }

    .troco-linha {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      color: #2a7a2a;
      font-weight: 600;
    }

    .pagamento-badge {
      display: inline-block;
      background: #ede4f7;
      color: #4a2b58;
      font-family: 'Poppins', sans-serif;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
    }

    .rodape {
      text-align: center;
      font-size: 11px;
      color: #7d638a;
      padding: 12px 16px 16px;
      border-top: 1px dashed #cbb4e6;
      margin-top: 4px;
    }

    .btn-imprimir {
      display: block;
      width: calc(100% - 32px);
      margin: 0 16px 10px;
      background: #4a2b58;
      color: white;
      padding: 12px;
      border: none;
      cursor: pointer;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      border-radius: 8px;
    }

    .btn-voltar {
      display: block;
      width: calc(100% - 32px);
      margin: 0 16px 16px;
      background: none;
      color: #4a2b58;
      padding: 10px;
      border: 2px solid #4a2b58;
      cursor: pointer;
      font-size: 13px;
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      border-radius: 8px;
      text-align: center;
      text-decoration: none;
    }

    @media print {
      body {
        background: none;
        padding: 0;
      }

      .nota {
        box-shadow: none;
        border-radius: 0;
      }

      .btn-imprimir,
      .btn-voltar {
        display: none;
      }
    }
  </style>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #f8efff 0%, #fbf6ff 100%);
    }

    .nota {
      width: 420px;
      border-radius: 20px;
      box-shadow: 0 18px 45px rgba(115, 83, 169, 0.08);
    }

    .nota-header {
      background: linear-gradient(180deg, #7d5993 0%, #67437f 100%);
      color: #ffffff;
    }

    .nota-header .loja {
      font-size: 22px;
      letter-spacing: 0.08em;
    }

    .nota-body {
      padding: 24px;
    }

    .info-linha span {
      color: #5e4974;
    }

    table {
      background: #f9f1ff;
      border-radius: 16px;
      overflow: hidden;
    }

    .btn-imprimir,
    .btn-voltar {
      transition: transform 0.2s;
    }

    .btn-imprimir:hover,
    .btn-voltar:hover {
      transform: translateY(-1px);
    }
  </style>
</head>

<body>
  <div class="nota">

    <div class="nota-header">
      <div class="loja">🟣 DOCES LILÁS</div>
      <div class="subtitulo">Confeitaria Artesanal — Recife, PE</div>
      <div class="numero">NOTA DE COMPRA Nº <?php echo $numero_nota; ?></div>
    </div>

    <div class="nota-body">

      <div class="info-linha">
        <span>Data:</span>
        <span><?php echo $data_formatada; ?></span>
      </div>
      <div class="info-linha">
        <span>Pagamento:</span>
        <span class="pagamento-badge"><?php echo $label_pag; ?></span>
      </div>

      <hr class="divider">

      <table>
        <thead>
          <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Unit.</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($itens as $item): ?>
            <tr>
              <td><?php echo htmlspecialchars($item['nome_produto']); ?></td>
              <td><?php echo $item['quantidade']; ?></td>
              <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
              <td>R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <hr class="divider">

      <div class="total-bloco">
        <div class="total-linha destaque">
          <span>TOTAL</span>
          <span>R$ <?php echo number_format($venda['total'], 2, ',', '.'); ?></span>
        </div>

        <?php if ($venda['pagamento'] === 'dinheiro' && $venda['troco'] > 0): ?>
          <div class="troco-linha">
            <span>Troco:</span>
            <span>R$ <?php echo number_format($venda['troco'], 2, ',', '.'); ?></span>
          </div>
        <?php endif; ?>
      </div>

    </div>

    <div class="rodape">
      Obrigado pela preferência! Volte sempre 🟣<br>
      Este documento não possui valor fiscal.
    </div>

    <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Nota</button>
    <a class="btn-voltar" href="index.html">← Continuar Comprando</a>

  </div>
</body>

</html>