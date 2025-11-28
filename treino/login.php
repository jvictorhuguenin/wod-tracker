<?php
session_start();
require 'conexao.php';

$msgErro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'] ?? 'aluno';
        header('Location: index.php'); 
        exit;
    } else {
        $msgErro = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Login - Sistema Treinos</title>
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
  .login-container {
      background-color: #F5EFE6; 
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
      width: 100%;
      max-width: 400px;
  }
</style>

</head>
<body>

<div class="login-container">
  <h3 class="text-center mb-4">Login</h3>

  <?php if ($msgErro): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($msgErro) ?></div>
  <?php endif; ?>

  <form method="POST" onsubmit="return validarFormulario()">
    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" id="email" name="email" class="form-control" required autofocus />
    </div>
    <div class="mb-3">
      <label for="senha" class="form-label">Senha</label>
      <input type="password" id="senha" name="senha" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-primary w-100">Entrar</button>
  </form>

  <div class="mt-3 d-flex justify-content-between">
    <a href="cadastro.php">Nao tem conta?</a>
    <a href="quemsomos.php">Quem somos</a>
  </div>
</div>

<script>
function validarFormulario() {
  const email = document.getElementById("email").value.trim();
  const senha = document.getElementById("senha").value.trim();
  if (!email || !senha) {
    alert("Preencha todos os campos!");
    return false;
  }
  return true;
}
</script>

</body>
</html>
