<?php
// === Registro de acessos de produtos ===

// Define o fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Caminho do arquivo onde os acessos serão guardados
$file = __DIR__ . '/acessos_produtos.txt';

// Nome da página atual (por exemplo: iphone.php)
$paginaAtual = basename($_SERVER['PHP_SELF']);

// Nome do produto (caso queira registrar o nome exibido na página)
$nomeProduto = isset($nomeProduto) ? $nomeProduto : ''; // você pode definir isso dentro de cada produto.php

// Cria o registro
$novoAcesso = [
    "pagina" => $paginaAtual,
    "produto" => $nomeProduto,
    "ip" => $_SERVER['REMOTE_ADDR'],
    "data" => date("Y-m-d H:i:s")
];

// Lê os acessos anteriores (se houver)
$dados = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Adiciona o novo acesso
$dados[] = $novoAcesso;

// Salva o arquivo novamente
file_put_contents($file, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Conta acessos totais e por produto
$total = count($dados);
$contagemProdutos = [];

foreach ($dados as $acesso) {
    $p = $acesso['pagina'];
    $contagemProdutos[$p] = ($contagemProdutos[$p] ?? 0) + 1;
}

// Exemplo: mostrar contagem do produto atual
if (isset($contagemProdutos[$paginaAtual])) {
    $totalProduto = $contagemProdutos[$paginaAtual];
    echo "<p style='font-family:sans-serif;font-size:12px;color:#444;'>Este produto já foi visualizado <b>$totalProduto</b> vezes.</p>";
}
?>
