<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$tipo_usuario = $_SESSION['tipo_usuario'] ?? 'aluno';
$isProfessor = $tipo_usuario === 'professor';
$treino_id = $_GET['id'] ?? null;

if (!$treino_id) {
    echo "Treino nao especificado.";
    exit;
}

$stmt = $pdo->prepare("
    SELECT t.*, u.nome AS professor_nome
    FROM treinos t
    JOIN usuarios u ON u.id = t.professor_id
    WHERE t.id = ?
");
$stmt->execute([$treino_id]);
$treino = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$treino) {
    echo "Treino nao encontrado.";
    exit;
}

$podeEditar = $isProfessor && ($treino['professor_id'] == $usuario_id);
$modoEditar = $podeEditar && isset($_GET['editar']);
$msg = '';

$horariosPadrao = ['06:00','07:00','08:00','16:00','17:00','18:00','19:00','20:00'];
$capacidadeHorario = 32;

// Check-in atual do usuario
$stmt = $pdo->prepare("SELECT horario FROM checkins WHERE treino_id = ? AND usuario_id = ?");
$stmt->execute([$treino_id, $usuario_id]);
$meuCheckin = $stmt->fetch(PDO::FETCH_ASSOC);
$meuHorario = $meuCheckin['horario'] ?? null;

// Registrar check-in direto pelo horario escolhido
if (!$isProfessor && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['horario'])) {
    $horarioEscolhido = $_POST['horario'];
    if (in_array($horarioEscolhido, $horariosPadrao, true)) {
        if ($meuCheckin) {
            $stmt = $pdo->prepare("UPDATE checkins SET horario = ?, data_checkin = NOW() WHERE treino_id = ? AND usuario_id = ?");
            $stmt->execute([$horarioEscolhido, $treino_id, $usuario_id]);
            $msg = "Check-in atualizado para {$horarioEscolhido}.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO checkins (treino_id, usuario_id, horario, data_checkin) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$treino_id, $usuario_id, $horarioEscolhido]);
            $msg = "Check-in confirmado em {$horarioEscolhido}.";
        }
        $meuHorario = $horarioEscolhido;
    } else {
        $msg = "Horario invalido.";
    }
}

// Cancelar check-in
if (!$isProfessor && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar_checkin'])) {
    $stmt = $pdo->prepare("DELETE FROM checkins WHERE treino_id = ? AND usuario_id = ?");
    $stmt->execute([$treino_id, $usuario_id]);
    $meuHorario = null;
    $msg = "Check-in cancelado.";
}

// Atualizar treino
if ($podeEditar && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_treino'])) {
    $novoNome = trim($_POST['nome'] ?? '');
    $novaData = $_POST['data_treino'] ?? $treino['data_treino'];
    $strength = trim($_POST['bloco_strength'] ?? '');
    $skill = trim($_POST['bloco_skill'] ?? '');
    $metcon = trim($_POST['bloco_metcon'] ?? '');
    $timeCap = $_POST['time_cap_min'] !== '' ? (int)$_POST['time_cap_min'] : null;
    $observacoes = trim($_POST['observacoes'] ?? '');

    if ($novoNome !== '' && $novaData !== '') {
        $stmt = $pdo->prepare("
            UPDATE treinos
            SET nome = ?, data_treino = ?, bloco_strength = ?, bloco_skill = ?, bloco_metcon = ?, time_cap_min = ?, observacoes = ?
            WHERE id = ? AND professor_id = ?
        ");
        $stmt->execute([$novoNome, $novaData, $strength, $skill, $metcon, $timeCap, $observacoes, $treino_id, $usuario_id]);
        $msg = "Treino atualizado.";

        $treino['nome'] = $novoNome;
        $treino['data_treino'] = $novaData;
        $treino['bloco_strength'] = $strength;
        $treino['bloco_skill'] = $skill;
        $treino['bloco_metcon'] = $metcon;
        $treino['time_cap_min'] = $timeCap;
        $treino['observacoes'] = $observacoes;
    } else {
        $msg = "Informe nome e data do treino.";
    }
}

// Excluir exercicio
if ($podeEditar && isset($_GET['excluir'])) {
    $idEx = $_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM exercicios WHERE id = ? AND treino_id = ?");
    $stmt->execute([$idEx, $treino_id]);
    $msg = "Exercicio excluido com sucesso.";
}

// Atualizar exercicio
if ($podeEditar && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar'])) {
    $idEx = $_POST['exercicio_id'];
    $novaCarga = (float)$_POST['carga'];
    $novaRep = (int)$_POST['repeticoes'];

    $stmt = $pdo->prepare("UPDATE exercicios SET carga = ?, repeticoes = ? WHERE id = ? AND treino_id = ?");
    $stmt->execute([$novaCarga, $novaRep, $idEx, $treino_id]);
    $msg = "Exercicio atualizado.";
}

// Adicionar exercicio
if ($podeEditar && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adicionar'])) {
    $nome = trim($_POST['nome']);
    $series = (int)$_POST['series'];
    $repeticoes = (int)$_POST['repeticoes'];
    $carga = (float)$_POST['carga'];

    $stmt = $pdo->prepare("INSERT INTO exercicios (treino_id, nome, series, repeticoes, carga) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$treino_id, $nome, $series, $repeticoes, $carga]);

    $msg = "Exercicio adicionado com sucesso.";
}

$stmt = $pdo->prepare("SELECT * FROM exercicios WHERE treino_id = ?");
$stmt->execute([$treino_id]);
$exercicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check-ins para contagem
$stmt = $pdo->prepare("SELECT horario FROM checkins WHERE treino_id = ?");
$stmt->execute([$treino_id]);
$checkins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Treino - <?= htmlspecialchars($treino['nome']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: url('img/gym.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }
    .container-treino {
      background-color: #F5EFE6;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px #000;
      max-width: 900px;
      margin: 40px auto;
    }
    .card-header {
      font-weight: bold;
      text-transform: uppercase;
    }
  </style>
</head>
<body>
  <div class="container-treino">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="mb-1"><?= htmlspecialchars($treino['nome']) ?></h3>
        <small class="text-muted">Data: <?= date('d/m/Y', strtotime($treino['data_treino'])) ?> â€¢ Professor: <?= htmlspecialchars($treino['professor_nome']) ?></small>
      </div>
      <div class="d-flex gap-2">
        <?php if ($podeEditar && !$modoEditar): ?>
          <a href="?id=<?= $treino_id ?>&editar=1" class="btn btn-outline-primary btn-sm">Editar treino</a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-secondary btn-sm">Voltar</a>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($modoEditar): ?>
      <div class="card mb-4">
        <div class="card-header bg-light">Editar treino</div>
        <div class="card-body">
          <form method="POST" class="row g-3">
            <input type="hidden" name="atualizar_treino" value="1">
            <div class="col-md-8">
              <label class="form-label">Nome</label>
              <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($treino['nome']) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Data</label>
              <input type="date" name="data_treino" class="form-control" value="<?= htmlspecialchars($treino['data_treino']) ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Strength</label>
              <textarea name="bloco_strength" class="form-control" rows="2"><?= htmlspecialchars($treino['bloco_strength'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Skill</label>
              <textarea name="bloco_skill" class="form-control" rows="2"><?= htmlspecialchars($treino['bloco_skill'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Metcon</label>
              <textarea name="bloco_metcon" class="form-control" rows="3"><?= htmlspecialchars($treino['bloco_metcon'] ?? '') ?></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Time cap (min)</label>
              <input type="number" name="time_cap_min" class="form-control" value="<?= htmlspecialchars($treino['time_cap_min']) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Observacoes</label>
              <textarea name="observacoes" class="form-control" rows="2"><?= htmlspecialchars($treino['observacoes'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">Salvar treino</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!$modoEditar): ?>
      <?php
        $hasStrength = !empty(trim($treino['bloco_strength'] ?? ''));
        $hasSkill = !empty(trim($treino['bloco_skill'] ?? ''));
        $hasMetcon = !empty(trim($treino['bloco_metcon'] ?? ''));
      ?>

      <div class="row g-3 mb-4">
        <?php if ($hasStrength): ?>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-light">Strength</div>
            <div class="card-body">
              <?= nl2br(htmlspecialchars($treino['bloco_strength'])) ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($hasSkill): ?>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-light">Skill</div>
            <div class="card-body">
              <?= nl2br(htmlspecialchars($treino['bloco_skill'])) ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($hasMetcon): ?>
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-light">Metcon</div>
            <div class="card-body">
              <?= nl2br(htmlspecialchars($treino['bloco_metcon'])) ?>
              <?php if (!empty($treino['time_cap_min'])): ?>
                <p class="mt-2"><strong>Time cap:</strong> <?= (int)$treino['time_cap_min'] ?> min</p>
              <?php endif; ?>
              <?php if (!empty($treino['observacoes'])): ?>
                <p class="mt-2"><strong>Notas:</strong> <?= nl2br(htmlspecialchars($treino['observacoes'])) ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($podeEditar && $modoEditar): ?>
      <h5 class="mb-3">Complementos / acessorios</h5>
      <?php foreach ($exercicios as $index => $ex): ?>
        <form method="POST" class="row g-3 mb-3 align-items-end">
          <input type="hidden" name="exercicio_id" value="<?= $ex['id'] ?>" />
          <div class="col-md-4">
            <label class="form-label">Nome</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($ex['nome']) ?>" disabled />
          </div>
          <div class="col-md-2">
            <label class="form-label">Series</label>
            <input type="number" class="form-control" value="<?= $ex['series'] ?>" disabled />
          </div>
          <div class="col-md-2">
            <label class="form-label">Reps</label>
            <input type="number" name="repeticoes" class="form-control" value="<?= $ex['repeticoes'] ?>" required />
          </div>
          <div class="col-md-2">
            <label class="form-label">Carga</label>
            <input type="number" name="carga" class="form-control" step="0.1" value="<?= $ex['carga'] ?>" required />
          </div>
          <div class="col-md-2">
            <div class="d-flex gap-2">
              <button type="submit" name="atualizar" class="btn btn-primary btn-sm">Atualizar</button>
              <a href="?id=<?= $treino_id ?>&excluir=<?= $ex['id'] ?>&editar=1" class="btn btn-outline-danger btn-sm" onclick="return confirm('Excluir exercicio?')">Excluir</a>
            </div>
          </div>
        </form>
        <?php if ($index < count($exercicios) - 1): ?>
          <hr class="my-3" />
        <?php endif; ?>
      <?php endforeach; ?>

      <hr />
      <h6 class="mb-3">Adicionar novo exercicio</h6>
      <form method="POST" class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Nome</label>
          <input type="text" name="nome" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">Series</label>
          <input type="number" name="series" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">Reps</label>
          <input type="number" name="repeticoes" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">Carga</label>
          <input type="number" name="carga" class="form-control" step="0.1" required />
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" name="adicionar" class="btn btn-primary w-100">Adicionar</button>
        </div>
      </form>
    <?php elseif (count($exercicios) > 0): ?>
      <div class="card mb-3">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <span>Acessorios cadastrados</span>
          <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#colAcessorios" aria-expanded="false" aria-controls="colAcessorios">Mostrar/ocultar</button>
        </div>
        <div class="collapse" id="colAcessorios">
          <ul class="list-group list-group-flush">
            <?php foreach ($exercicios as $ex): ?>
              <li class="list-group-item">
                <strong><?= htmlspecialchars($ex['nome']) ?></strong> - Series <?= (int)$ex['series'] ?> - Reps <?= (int)$ex['repeticoes'] ?> - Carga <?= htmlspecialchars($ex['carga']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!$modoEditar): ?>
      <div class="card mb-4 mt-3">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <span>Check-in</span>
          <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#colCheckin" aria-expanded="false" aria-controls="colCheckin">Mostrar/ocultar</button>
        </div>
        <div class="card-body collapse" id="colCheckin">
          <?php
            $porHorario = array_fill_keys($horariosPadrao, 0);
            foreach ($checkins as $c) {
                if (isset($porHorario[$c['horario']])) {
                    $porHorario[$c['horario']]++;
                } else {
                    $porHorario[$c['horario']] = 1;
                }
            }
          ?>
          <ul class="list-group list-group-flush">
            <?php foreach ($porHorario as $h => $qtde): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <strong><?= htmlspecialchars($h) ?></strong>
                  <span class="badge bg-primary ms-2"><?= $qtde ?> / <?= $capacidadeHorario ?></span>
                </div>
                <?php if (!$isProfessor): ?>
                  <?php if ($meuHorario === $h): ?>
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge bg-success">Confirmado</span>
                      <form method="POST" class="mb-0">
                        <input type="hidden" name="cancelar_checkin" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
                      </form>
                    </div>
                  <?php else: ?>
                    <form method="POST" class="mb-0">
                      <input type="hidden" name="horario" value="<?= $h ?>">
                      <button type="submit" class="btn btn-sm btn-outline-success">Escolher</button>
                    </form>
                  <?php endif; ?>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    setTimeout(() => {
      const alerta = document.querySelector('.alert');
      if (alerta) {
        alerta.style.transition = 'opacity 0.5s ease';
        alerta.style.opacity = '0';
        setTimeout(() => alerta.remove(), 500);
      }
    }, 5000);
  </script>
</body>
</html>
