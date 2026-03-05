<?php
// Inclui a classe que tem o método deletarUsuario
require_once 'Usuario.php';

// Verifica se o ID do usuário foi enviado
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // garante que seja um número inteiro

    // Instancia o objeto da classe
    $usuario = new Usuario("localhost", "crud_cfitel", "root", "");

    // Chama o método deletarUsuario
    $resultado = $usuario->deletarUsuario($id);

    if ($resultado) {
        echo "Usuário deletado com sucesso!";
    } else {
        echo "Erro ao deletar o usuário.";
    }
} else {
    echo "ID do usuário não fornecido.";
}
