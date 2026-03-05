<?php
require_once 'Usuario.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Instancia o objeto da classe
    $usuario = new Usuario("localhost", "crud_cfitel", "root", "");

    if ($usuario->deletarUsuario($id)) {
        // Redireciona para a página anterior
        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            // Caso não tenha referer, redireciona para a página inicial
            header('Location: index.php');
        }
        exit; // sempre colocar exit após redirecionamento
    } else {
        echo "Erro ao deletar o usuário.";
    }
} else {
    echo "ID do usuário não fornecido.";
}