<?php

session_start();

require "Usuario.php";

$usuario = new Usuario("localhost", "crud_cfitel", "root", "");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = $_POST['usuario'];
  $senha = $_POST['senha'];

  $login = $usuario->login($email, $senha);

  if ($login) {

    $_SESSION['usuario'] = $login['nome'];

    header("Location: usuarios.php");
    exit;
  } else {

    echo "Usuário ou senha inválidos";
  }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <h2>Login</h2>
    <form action="" method="POST">
      <input type="text" placeholder="Usuário" name="usuario" required>
      <input type="password" placeholder="Senha" name="senha" required>
      <button type="submit">Entrar</button>
    </form>
  </div>
</body>

</html>