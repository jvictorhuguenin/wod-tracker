<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'], $_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'professor') {
    header('Location: login.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $dataTreino = $_POST['data_treino'] ?? '';
    $strength = trim($_POST['bloco_strength'] ?? '');
    $skill = trim($_POST['bloco_skill'] ?? '');
    $metcon = trim($_POST['bloco_metcon'] ?? '');
    $timeCap = $_POST['time_cap_min'] !== '' ? (int)$_POST['time_cap_min'] : null;
    $observacoes = trim($_POST['observacoes'] ?? '');

    if ($nome !== '' && $dataTreino !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO treinos (professor_id, nome, data_treino, bloco_strength, bloco_skill, bloco_metcon, time_cap_min, observacoes, data_criacao)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $nome,
            $dataTreino,
            $strength,
            $skill,
            $metcon,
            $timeCap,
            $observacoes
        ]);

        header('Location: index.php');
        exit;
    } else {
        $erro = "Digite o nome do treino e a data.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Criar Treino</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('img/gym.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }
    .treino-form {
      background-color: #F5EFE6;
      padding: 32px;
      border-radius: 15px;
      max-width: 700px;
      margin: 60px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>

<div class="treino-form">
  <h3 class="text-center mb-4">Criar Novo Treino</h3>

  <?php if ($erro): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="row g-3">
      <div class="col-md-8">
        <label for="nome" class="form-label">Nome do Treino</label>
        <input type="text" name="nome" id="nome" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label for="data_treino" class="form-label">Data do Treino</label>
        <input type="date" name="data_treino" id="data_treino" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="col-12">
        <label for="bloco_strength" class="form-label">Strength</label>
        <textarea name="bloco_strength" id="bloco_strength" class="form-control" rows="2" placeholder="Back squat 5x3 @80%"></textarea>
      </div>
      <div class="col-12">
        <label for="bloco_skill" class="form-label">Skill</label>
        <textarea name="bloco_skill" id="bloco_skill" class="form-control" rows="2" placeholder="Gymnastics, double-unders, etc."></textarea>
      </div>
      <div class="col-12">
        <label for="bloco_metcon" class="form-label">Metcon</label>
        <textarea name="bloco_metcon" id="bloco_metcon" class="form-control" rows="4" placeholder="AMRAP 12: 12 wall balls, 9 toes-to-bar, 6 power cleans..."></textarea>
      </div>
      <div class="col-md-4">
        <label for="time_cap_min" class="form-label">Time cap (minutos)</label>
        <input type="number" name="time_cap_min" id="time_cap_min" class="form-control" min="0" step="1">
      </div>
      <div class="col-12">
        <label for="observacoes" class="form-label">Notas/observações</label>
        <textarea name="observacoes" id="observacoes" class="form-control" rows="2"></textarea>
      </div>
    </div>
    <div class="d-flex justify-content-between mt-4">
      <a href="index.php" class="btn btn-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Criar</button>
    </div>
  </form>
</div>

</body>
</html>
