<?php
session_start();
require "Usuario.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuario = new Usuario("localhost", "crud_cfitel", "root", "");

// pegar lista de usuarios
$usuarios = $usuario->listarUsuarios();

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php require "header.php"; ?>

    <div class="container">

        <h1>Lista de Usuários</h1>

        <a href="add-usuario.php">
            <button class="add-btn">Adicionar Usuário</button>
        </a>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($usuarios as $u): ?>

                    <tr>

                        <td><?php echo $u['id']; ?></td>

                        <td><?php echo $u['nome']; ?></td>

                        <td><?php echo $u['email']; ?></td>

                        <td>

                            <a href="add-usuario.php?id=<?php echo $u['id']; ?>">
                                <button class="action-btn edit-btn">Editar</button>
                            </a>

                            <a href="deletar.php?id=<?php echo $u['id']; ?>">
                                <button class="action-btn delete-btn">Excluir</button>
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>

</html>