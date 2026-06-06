<?php
session_start();
// Conecta ao banco de dados usando a função já existente no projeto
require_once '../../config.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['usuario_tipo'] ?? 'cliente') !== 'admin') {
    header('Location: ../ecommerce/index.html');
    exit;
}

class RelatorioDoces
{
    private $dados;
    private $titulo;

    public function __construct($dados, $titulo = "Relatório Geral")
    {
        $this->dados = $dados;
        $this->titulo = $titulo;
    }

    public function renderizar()
    {
        echo "<div class='report-head'>";
        echo "  <h1>{$this->titulo}</h1>";
        echo "  <p>Lista completa de produtos cadastrados, preços e estoque disponível.</p>";
        echo "</div>";

        echo "<div class='table-responsive'>";
        echo "<table class='report-table'>";
        echo "<thead>";
        echo "  <tr>";
        echo "    <th>ID</th>";
        echo "    <th>Produto</th>";
        echo "    <th>Categoria</th>";
        echo "    <th>Preço</th>";
        echo "    <th>Estoque</th>";
        echo "    <th>Paridade</th>";
        echo "  </tr>";
        echo "</thead>";
        echo "<tbody>";

        foreach ($this->dados as $index => $item) {
            $ehPar = ($index % 2 === 0);
            $label = $ehPar ? 'Par' : 'Ímpar';

            echo "<tr>";
            echo "  <td>{$item['id']}</td>";
            echo "  <td>{$item['nome']}</td>";
            echo "  <td>{$item['categoria']}</td>";
            echo "  <td>R$ " . number_format($item['preco'], 2, ',', '.') . "</td>";
            echo "  <td>{$item['estoque_atual']}</td>";
            echo "  <td>{$label}</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    }
}

$pdo = conectar();

$sql = "SELECT p.id, p.nome, p.preco, p.estoque_atual, c.nome AS categoria
        FROM produtos p
        JOIN categorias c ON p.id_categoria = c.id
        ORDER BY p.id";

$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll();
$relatorio = new RelatorioDoces($produtos, "Relatório de Produtos — Doces Lilás");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Administrativo — Doces Lilás</title>
    <link rel="stylesheet" href="../../css/global.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
</head>

<body>
    <nav class="navbar">
        <div class="brand">
            <svg width="36" height="36" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                <g fill="none" stroke="#7d5993" stroke-width="3">
                    <path d="M16 34c0-8 6-14 16-14s16 6 16 14v6H16v-6z" />
                    <rect x="20" y="40" width="24" height="8" rx="3" />
                </g>
            </svg>
            <div class="brand-text">DOCES LILÁS</div>
        </div>
        <ul class="nav-links">
            <li><a href="login.php">Acesso</a></li>
            <li><a href="../ecommerce/index.html">Loja</a></li>
        </ul>
    </nav>

    <main class="container" style="padding-top: 28px; padding-bottom: 40px;">
        <section class="report-card">
            <?php $relatorio->renderizar(); ?>
        </section>
    </main>
</body>

</html>