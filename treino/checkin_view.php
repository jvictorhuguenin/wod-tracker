<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Check-in</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: url('img/gym.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-checkin {
      background-color: rgba(255,255,255,0.95);
      padding: 24px;
      border-radius: 15px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.35);
    }
  </style>
</head>
<body>
  <div class="card-checkin">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="mb-0">Check-in</h4>
        <small class="text-muted"><?= htmlspecialchars($treino['nome']) ?> - <?= date('d/m/Y', strtotime($treino['data_treino'])) ?></small><br>
        <small class="text-muted">Professor: <?= htmlspecialchars($treino['professor_nome']) ?></small>
      </div>
      <a href="treino.php?id=<?= $treinoId ?>" class="btn btn-secondary btn-sm">Voltar</a>
    </div>

    <?php if (!empty($msg)): ?>
      <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label class="form-label" for="horario">Escolha o horario</label>
      <select name="horario" id="horario" class="form-select" required>
        <option value="" disabled <?= $checkinExistente ? '' : 'selected' ?>>Selecione um horario</option>
        <?php foreach ($horarios as $h): ?>
          <option value="<?= $h ?>" <?= ($checkinExistente && $checkinExistente['horario'] === $h) ? 'selected' : '' ?>><?= $h ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-success mt-3 w-100"><?= $checkinExistente ? 'Atualizar check-in' : 'Confirmar presenca' ?></button>
    </form>

    <?php if ($checkinExistente): ?>
      <form method="POST" class="mt-2">
        <input type="hidden" name="cancelar" value="1">
        <button type="submit" class="btn btn-outline-danger w-100">Cancelar check-in</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
