<?php
// Camada de logica: processa dados e delega renderizacao para o view.
session_start();
require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

function redirectToTreino(int $treinoId): void
{
    header("Location: treino.php?id={$treinoId}");
    exit;
}

$usuarioId = (int)($_SESSION['usuario_id'] ?? 0);
$treinoId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$horarios = ['06:00','07:00','08:00','16:00','17:00','18:00','19:00','20:00'];
$msg = '';

if (!$treinoId) {
    die('Treino nao informado.');
}

// Dados do treino + professor
$stmt = $pdo->prepare("
    SELECT t.id, t.nome, t.data_treino, u.nome AS professor_nome
    FROM treinos t
    JOIN usuarios u ON u.id = t.professor_id
    WHERE t.id = ?
");
$stmt->execute([$treinoId]);
$treino = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$treino) {
    die('Treino nao encontrado.');
}

// Check-in existente do usuario
$stmt = $pdo->prepare("SELECT * FROM checkins WHERE treino_id = ? AND usuario_id = ?");
$stmt->execute([$treinoId, $usuarioId]);
$checkinExistente = $stmt->fetch(PDO::FETCH_ASSOC);

// Cancelar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar'])) {
    $stmt = $pdo->prepare("DELETE FROM checkins WHERE treino_id = ? AND usuario_id = ?");
    $stmt->execute([$treinoId, $usuarioId]);
    redirectToTreino($treinoId);
}

// Confirmar/atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['horario'])) {
    $horario = $_POST['horario'];
    if (!in_array($horario, $horarios, true)) {
        $msg = 'Horario invalido.';
    } else {
        if ($checkinExistente) {
            $stmt = $pdo->prepare("UPDATE checkins SET horario = ?, data_checkin = NOW() WHERE id = ?");
            $stmt->execute([$horario, $checkinExistente['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO checkins (treino_id, usuario_id, horario, data_checkin) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$treinoId, $usuarioId, $horario]);
        }
        redirectToTreino($treinoId);
    }
}

$viewData = [
    'treino' => $treino,
    'treinoId' => $treinoId,
    'horarios' => $horarios,
    'checkinExistente' => $checkinExistente,
    'msg' => $msg,
];

extract($viewData, EXTR_SKIP);
require __DIR__ . '/checkin_view.php';
