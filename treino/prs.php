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

$msgErro = '';
$msgSucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Atualizar PR existente
    if (isset($_POST['pr_id'])) {
        $prId = (int)$_POST['pr_id'];
        $movimento = trim($_POST['movimento'] ?? '');
        $valor = $_POST['valor'] ?? '';
        $unidade = trim($_POST['unidade'] ?? 'kg');
        $dataRegistro = $_POST['data_registro'] ?? date('Y-m-d');
        $obs = trim($_POST['observacao'] ?? '');

        if ($movimento === '' || $valor === '' || $unidade === '') {
            $msgErro = "Preencha movimento, valor e unidade.";
        } else {
            $stmt = $pdo->prepare("
                UPDATE personal_records
                SET movimento = ?, valor = ?, unidade = ?, data_registro = ?, observacao = ?
                WHERE id = ? AND usuario_id = ?
            ");
            $stmt->execute([$movimento, $valor, $unidade, $dataRegistro, $obs, $prId, $usuario_id]);
            $msgSucesso = "PR atualizado.";
        }
    } else {
        // Novo PR
        $movimento = trim($_POST['movimento'] ?? '');
        $valor = $_POST['valor'] ?? '';
        $unidade = trim($_POST['unidade'] ?? 'kg');
        $dataRegistro = $_POST['data_registro'] ?? date('Y-m-d');
        $obs = trim($_POST['observacao'] ?? '');

        if ($movimento === '' || $valor === '' || $unidade === '') {
            $msgErro = "Preencha movimento, valor e unidade.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO personal_records (usuario_id, movimento, valor, unidade, data_registro, observacao)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$usuario_id, $movimento, $valor, $unidade, $dataRegistro, $obs]);
            $msgSucesso = "PR registrado.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM personal_records WHERE usuario_id = ? ORDER BY data_registro DESC, id DESC");
$stmt->execute([$usuario_id]);
$prs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Meus PRs</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('img/gym.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }
    .prs-container {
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
  <div class="prs-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0">PRs de <?= htmlspecialchars($nome_usuario) ?></h3>
        <small class="text-muted text-uppercase"><?= $isProfessor ? 'Professor' : 'Aluno' ?></small>
      </div>
      <a href="index.php" class="btn btn-secondary btn-sm">Voltar</a>
    </div>

    <?php if ($msgSucesso): ?>
      <div class="alert alert-success"><?= htmlspecialchars($msgSucesso) ?></div>
    <?php endif; ?>
    <?php if ($msgErro): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($msgErro) ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3 mb-4">
      <div class="col-md-4">
        <label class="form-label">Movimento</label>
        <input type="text" name="movimento" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Valor</label>
        <input type="number" step="0.01" name="valor" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Unidade</label>
        <select name="unidade" class="form-select">
          <option value="kg">kg</option>
          <option value="lbs">lbs</option>
          <option value="reps">reps</option>
          <option value="tempo">tempo</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Data</label>
        <input type="date" name="data_registro" class="form-control" value="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Observação</label>
        <input type="text" name="observacao" class="form-control">
      </div>
      <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">Registrar PR</button>
      </div>
    </form>

    <?php if (count($prs) > 0): ?>
      <ul class="list-group">
        <?php foreach ($prs as $i => $pr): ?>
          <?php $collapseId = 'editPr' . $pr['id']; ?>
          <li class="list-group-item">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <strong><?= htmlspecialchars($pr['movimento']) ?></strong><br>
                <small><?= htmlspecialchars($pr['valor']) . ' ' . htmlspecialchars($pr['unidade']) ?> • <?= date('d/m/Y', strtotime($pr['data_registro'])) ?></small>
                <?php if (!empty($pr['observacao'])): ?>
                  <div class="text-muted"><?= htmlspecialchars($pr['observacao']) ?></div>
                <?php endif; ?>
              </div>
              <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>">Editar</button>
            </div>
            <div class="collapse mt-3" id="<?= $collapseId ?>">
              <form method="POST" class="row g-2">
                <input type="hidden" name="pr_id" value="<?= $pr['id'] ?>">
                <div class="col-md-4">
                  <label class="form-label">Movimento</label>
                  <input type="text" name="movimento" class="form-control" value="<?= htmlspecialchars($pr['movimento']) ?>" required>
                </div>
                <div class="col-md-2">
                  <label class="form-label">Valor</label>
                  <input type="number" step="0.01" name="valor" class="form-control" value="<?= htmlspecialchars($pr['valor']) ?>" required>
                </div>
                <div class="col-md-2">
                  <label class="form-label">Unidade</label>
                  <select name="unidade" class="form-select">
                    <?php foreach (['kg','lbs','reps','tempo'] as $opt): ?>
                      <option value="<?= $opt ?>" <?= $pr['unidade'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2">
                  <label class="form-label">Data</label>
                  <input type="date" name="data_registro" class="form-control" value="<?= htmlspecialchars($pr['data_registro']) ?>" required>
                </div>
                <div class="col-md-12">
                  <label class="form-label">Observação</label>
                  <input type="text" name="observacao" class="form-control" value="<?= htmlspecialchars($pr['observacao'] ?? '') ?>">
                </div>
                <div class="col-12 d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                </div>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-muted">Nenhum PR registrado ainda.</p>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
