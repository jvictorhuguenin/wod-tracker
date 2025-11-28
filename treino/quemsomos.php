<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Quem Somos - Sistema Treinos</title>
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

    .quem-somos-container {
      background-color: #F5EFE6; 
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
      width: 100%;
      max-width: 500px;
    }

    .info-text p {
      margin-bottom: 0.5rem;
    }

    .btn-copiar {
      margin-left: 10px;
    }
  </style>
</head>
<body>

<div class="quem-somos-container">
  <h3 class="text-center mb-4">Quem Somos</h3>

  <p>Este sistema foi desenvolvido por João Victor, estudante de Ciência da Computação, com o objetivo de facilitar a gestão de treinos e aulas de CrossFit. A plataforma reúne organização, praticidade e tecnologia para apoiar alunos e professores no dia a dia do box.</p>
  
  <hr>
  
  <div class="info-text">
    <p><strong>Contato:</strong></p>

    <div class="d-flex justify-content-between align-items-center mb-2">
      <p id="email-joao" class="mb-0">jv_huguenin@id.uff.br</p>
      <button class="btn btn-outline-primary btn-sm" onclick="copiarTexto('email-joao')">Copiar</button>
    </div>
  </div>

  <div class="mt-4 text-center">
    <a href="login.php" class="btn btn-secondary">Voltar</a>
  </div>
</div>

<script>
function copiarTexto(id) {
  const texto = document.getElementById(id).textContent;
  navigator.clipboard.writeText(texto).then(() => {
    alert('Copiado: ' + texto);
  }).catch(err => {
    alert('Erro ao copiar: ' + err);
  });
}
</script>

</body>
</html>
