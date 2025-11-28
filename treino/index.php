<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuario';
$tipo_usuario = $_SESSION['tipo_usuario'] ?? 'aluno';
$isProfessor = $tipo_usuario === 'professor';

if ($isProfessor) {
    $stmt = $pdo->prepare("SELECT * FROM treinos WHERE professor_id = ? ORDER BY data_treino DESC");
    $stmt->execute([$usuario_id]);
    $treinos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $inicioSemana = date('Y-m-d', strtotime('monday this week'));
    $fimSemana = date('Y-m-d', strtotime($inicioSemana . ' +6 days'));
    $stmt = $pdo->prepare("
        SELECT t.*, u.nome AS professor_nome
        FROM treinos t
        JOIN usuarios u ON u.id = t.professor_id
        WHERE t.data_treino BETWEEN ? AND ?
        ORDER BY t.data_treino ASC
    ");
    $stmt->execute([$inicioSemana, $fimSemana]);
    $treinos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Home - Sistema Treinos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('img/gym.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }
    .home-container {
      background-color: #F5EFE6;
      padding: 32px;
      border-radius: 15px;
      max-width: 900px;
      margin: 60px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>

<div class="home-container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h3 class="mb-0">Bem-vindo, <?= htmlspecialchars($nome_usuario) ?>!</h3>
      <small class="text-muted text-uppercase"><?= $isProfessor ? 'Professor' : 'Aluno' ?></small>
    </div>
    <a href="logout.php" class="btn btn-danger">Sair</a>
  </div>

  <div class="d-flex flex-wrap gap-2 mb-3">
    <?php if ($isProfessor): ?>
      <a href="criar_treino.php" class="btn btn-success">Criar novo treino</a>
      <a href="criar_professor.php" class="btn btn-outline-secondary">Novo professor</a>
    <?php else: ?>
      <a href="prs.php" class="btn btn-outline-primary">Meus PRs</a>
    <?php endif; ?>
  </div>

  <h4><?= $isProfessor ? 'Treinos que você criou' : 'Treinos da semana' ?></h4>

  <?php if (count($treinos) > 0): ?>
    <ul class="list-group">
      <?php foreach ($treinos as $treino): ?>
        <li class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
          <div>
            <strong><?= htmlspecialchars($treino['nome']) ?></strong><br>
            <small>
              <?= date('d/m/Y', strtotime($treino['data_treino'])) ?>
              <?php if (!$isProfessor): ?>
                • <?= htmlspecialchars($treino['professor_nome']) ?>
              <?php endif; ?>
            </small>
          </div>
          <div class="mt-2 mt-md-0">
            <a href="treino.php?id=<?= $treino['id'] ?>" class="btn btn-primary btn-sm">Abrir</a>
            <?php if ($isProfessor): ?>
              <a href="excluir_treino.php?id=<?= $treino['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p class="mt-3"><?= $isProfessor ? 'Você ainda não cadastrou treinos.' : 'Nenhum treino cadastrado para esta semana.' ?></p>
  <?php endif; ?>
</div>

</body>
</html>
