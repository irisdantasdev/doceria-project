<?php
require_once '../../config.php';

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados || empty($dados['itens'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Carrinho vazio']);
    exit;
}

$pdo = conectar();

$total = 0;
foreach ($dados['itens'] as $item) {
    $total += $item['preco'] * $item['quantidade'];
}

$pagamento = $dados['pagamento'] ?? 'nao_informado';
$troco = $dados['troco'] ?? '0.00';

// 1. Registra a venda
$stmt = $pdo->prepare("INSERT INTO vendas (total, pagamento, troco) VALUES (?, ?, ?)");
$stmt->execute([$total, $pagamento, $troco]);
$venda_id = $pdo->lastInsertId();

// 2. Registra itens, baixa estoque e movimentação
$stmtItem = $pdo->prepare(
    "INSERT INTO itens_venda (venda_id, produto_id, nome_produto, quantidade, preco_unitario)
     VALUES (?, ?, ?, ?, ?)"
);
$stmtEstoque = $pdo->prepare(
    "UPDATE produtos SET estoque_atual = estoque_atual - ? WHERE id = ?"
);
$stmtMov = $pdo->prepare(
    "INSERT INTO movimentacoes (id_produto, tipo, quantidade, motivo) VALUES (?, 'SAIDA', ?, 'Venda PDV')"
);

foreach ($dados['itens'] as $item) {
    $stmtItem->execute([$venda_id, $item['id'], $item['nome'], $item['quantidade'], $item['preco']]);
    $stmtEstoque->execute([$item['quantidade'], $item['id']]);
    $stmtMov->execute([$item['id'], $item['quantidade']]);
}

echo json_encode(['venda_id' => $venda_id]);
