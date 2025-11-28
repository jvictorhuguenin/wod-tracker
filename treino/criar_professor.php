<?php
session_start();
require 'conexao.php';

$msgSucesso = '';
$msgErro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $msgErro = "Preencha todos os campos.";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES (?, ?, ?, 'professor')");

        try {
            $stmt->execute([$nome, $email, $senhaHash]);
            $msgSucesso = "Professor criado com sucesso.";
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $msgErro = "Esse e-mail já está cadastrado.";
            } else {
                $msgErro = "Erro ao cadastrar: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Novo Professor</title>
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
    .painel {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 15px;
      width: 100%;
      max-width: 480px;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>
  <div class="painel">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">Criar Professor</h4>
      <a href="index.php" class="btn btn-secondary btn-sm">Voltar</a>
    </div>

    <?php if ($msgSucesso): ?>
      <div class="alert alert-success"><?= htmlspecialchars($msgSucesso) ?></div>
    <?php endif; ?>

    <?php if ($msgErro): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($msgErro) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" id="nome" name="nome" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" id="senha" name="senha" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Criar</button>
    </form>
  </div>
</body>
</html>
