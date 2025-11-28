<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'], $_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'professor') {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$treino_id = $_GET['id'] ?? null;

if (!$treino_id) {
    echo "ID do treino não fornecido.";
    exit;
}

$stmt = $pdo->prepare("DELETE FROM treinos WHERE id = ? AND professor_id = ?");
$stmt->execute([$treino_id, $usuario_id]);

header('Location: index.php');
exit;
