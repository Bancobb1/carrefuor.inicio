<?php
// === Painel de Acessos - Edição Glass Neon ===
date_default_timezone_set('America/Sao_Paulo');

$file = __DIR__ . '/acessos.txt';
$dados = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
$contagem = [];
foreach ($dados as $a) {
    $p = $a['pagina'] ?? 'desconhecida';
    $contagem[$p] = ($contagem[$p] ?? 0) + 1;
}
arsort($contagem);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel Glass Neon</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: black;
    overflow: hidden;
    color: #00ff88;
    height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* === FUNDO MATRIX === */
  canvas#matrix {
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    opacity: 0.35;
    pointer-events: none;
  }

  h1 {
    text-align: center;
    padding: 15px 0;
    font-size: clamp(1.5rem, 2vw, 2rem);
    color: #00ff88;
    text-shadow: 0 0 15px #00ff88;
    z-index: 2;
  }

  .painel {
    position: relative;
    z-index: 2;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
    flex: 1;
  }

  .card {
    backdrop-filter: blur(12px);
    background: rgba(0, 0, 0, 0.45);
    border: 1px solid rgba(0, 255, 100, 0.4);
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(0, 255, 100, 0.25);
    padding: 20px;
  }

  .produtos {
    flex: 1 1 250px;
    max-width: 280px;
    min-width: 220px;
  }

  .produtos h2 {
    text-align: center;
    font-size: 1.1rem;
    color: #00ff88;
    margin-top: 0;
  }

  .produtos a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 6px 0;
    border-bottom: 1px solid rgba(0, 255, 100, 0.15);
    transition: color 0.2s;
  }
  .produtos a:hover { color: #00ff88; }

  .grafico {
    flex: 3 1 500px;
    min-width: 300px;
  }

  .rodape {
    z-index: 2;
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 15px;
    background: rgba(0, 0, 0, 0.6);
    border-top: 1px solid rgba(0,255,100,0.3);
    backdrop-filter: blur(8px);
    font-size: clamp(0.9rem, 1vw, 1rem);
  }

  .rodape div {
    text-align: center;
    flex: 1;
  }

  @media (max-width: 768px) {
    .painel {
      flex-direction: column;
      align-items: stretch;
      padding: 15px;
    }
    .produtos, .grafico {
      max-width: 100%;
    }
  }

  @media (max-width: 480px) {
    h1 { font-size: 1.2rem; }
    .rodape { flex-direction: column; gap: 10px; }
  }
</style>
</head>
<body>

<canvas id="matrix"></canvas>

<h1>Painel Glass Neon</h1>

<div class="painel">
  <div class="card produtos">
    <h2>Produtos</h2>
    <?php foreach($contagem as $pagina => $qtd): ?>
      <a href="<?= htmlspecialchars($pagina) ?>" target="_blank"><?= htmlspecialchars(str_replace('.php', '', $pagina)) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="card grafico">
    <canvas id="grafico"></canvas>
  </div>
</div>

<div class="rodape">
  <div><strong>Pix</strong><br><span></span></div>
  <div><strong>Cartão</strong><br><span></span></div>
</div>

<script>
// === GRÁFICO DE ACESSOS ===
const ctx = document.getElementById('grafico').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_keys($contagem)) ?>,
    datasets: [{
      label: 'Acessos',
      data: <?= json_encode(array_values($contagem)) ?>,
      backgroundColor: 'rgba(0,255,100,0.7)',
      borderColor: '#00ff88',
      borderWidth: 2,
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
        beginAtZero: true,
        ticks: { color: '#00ff88' },
        grid: { color: 'rgba(0,255,100,0.1)' }
      },
      x: {
        ticks: { color: '#00ff88' },
        grid: { display: false }
      }
    },
    plugins: { legend: { labels: { color: '#00ff88' } } }
  }
});

// === FUNDO MATRIX ===
const canvas = document.getElementById('matrix');
const ctx2 = canvas.getContext('2d');

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const binary = "000111100111110011000011";
const fontSize = 18;
let columns = Math.floor(canvas.width / fontSize);
let drops = Array(columns).fill(1);

function drawMatrix() {
  ctx2.fillStyle = "rgba(0, 0, 0, 0.07)";
  ctx2.fillRect(0, 0, canvas.width, canvas.height);
  ctx2.fillStyle = "#00ff88";
  ctx2.font = fontSize + "px monospace";
  for (let i = 0; i < drops.length; i++) {
    const text = binary[Math.floor(Math.random() * binary.length)];
    ctx2.fillText(text, i * fontSize, drops[i] * fontSize);
    if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) drops[i] = 0;
    drops[i]++;
  }
}
setInterval(drawMatrix, 40);

window.addEventListener('resize', () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
  columns = Math.floor(canvas.width / fontSize);
  drops = Array(columns).fill(1);
});
</script>

</body>
</html>
