<?php

session_start();

if (!isset($_SESSION['usuario'])) {
  header("Location: login.php");
  exit;
}

require "Usuario.php";

$usuarioObj = new Usuario("localhost", "crud_cfitel", "root", "");

$id = null;
$nome = "";
$email = "";

/* VERIFICA SE É EDIÇÃO */
if (isset($_GET['id'])) {

  $id = $_GET['id'];

  $usuario = $usuarioObj->buscarUsuarioPorId($id);

  $nome = $usuario['nome'];
  $email = $usuario['email'];
}

/* SALVAR DADOS */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = $_POST['senha'];

  if (isset($_POST['id']) && $_POST['id'] != "") {

    // editar
    $usuarioObj->atualizarUsuario($_POST['id'], $nome, $email, $senha);
  } else {

    // adicionar
    $usuarioObj->adicionarUsuario($nome, $email, $senha);
  }

  header("Location: usuarios.php");
  exit;
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuário</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<?php require "header.php"; ?>

  <div class="container">

    <h2><?php echo $id ? "Editar Usuário" : "Adicionar Usuário"; ?></h2>

    <form method="POST">

      <input type="hidden" name="id" value="<?php echo $id; ?>">

      <input
        type="text"
        placeholder="Nome"
        name="nome"
        value="<?php echo $nome; ?>"
        required>

      <input
        type="email"
        placeholder="Email"
        name="email"
        value="<?php echo $email; ?>"
        required>

      <input
        type="password"
        placeholder="Senha"
        name="senha"
        <?php echo $id ? "" : "required"; ?>>

        <button type="submit">
          <?php echo $id ? "Atualizar Usuário" : "Adicionar Usuário"; ?>
      </button>

    </form>

  </div>

</body>

</html>