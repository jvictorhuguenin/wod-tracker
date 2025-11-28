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
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES (?, ?, ?, 'aluno')");

        try {
            $stmt->execute([$nome, $email, $senhaHash]);
            $novoId = $pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $novoId;
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['tipo_usuario'] = 'aluno';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) { 
                $msgErro = "Esse e-mail jǭ estǭ cadastrado.";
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
  <title>Cadastro - Sistema Treinos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
  body {
    background: url('img/gym.jpg') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .cadastro-container {
    background-color: rgba(255, 255, 255, 0.9);
    padding: 50px;
    border-radius: 20px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
    width: 100%;
    max-width: 400px;
  }
</style>

</head>
<body>

<div class="cadastro-container">
  <h3 class="text-center mb-4">Cadastro</h3>

  <?php if ($msgSucesso): ?>
    <div class="alert alert-success"><?= $msgSucesso ?></div>
  <?php endif; ?>

  <?php if ($msgErro): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($msgErro) ?></div>
  <?php endif; ?>

  <form method="POST" onsubmit="return validarFormulario()">
    <div class="mb-3">
      <label for="nome" class="form-label">Nome</label>
      <input type="text" id="nome" name="nome" class="form-control" required autofocus />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" id="email" name="email" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="senha" class="form-label">Senha</label>
      <input type="password" id="senha" name="senha" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
  </form>

  <div class="mt-3 d-flex justify-content-between">
    <a href="login.php">Jǭ tem conta?</a>
    <a href="contato.php">Contatos</a>
  </div>
</div>

<script>
function validarFormulario() {
  const nome = document.getElementById("nome").value.trim();
  const email = document.getElementById("email").value.trim();
  const senha = document.getElementById("senha").value.trim();
  if (!nome || !email || !senha) {
    alert("Preencha todos os campos!");
    return false;
  }
  return true;
}
</script>

</body>
</html>
