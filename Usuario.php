<?php
class Usuario
{
    private $pdo;

    // Construtor: recebe os parâmetros da conexão
    public function __construct($host, $dbname, $usuario, $senha)
    {
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    // LOGIN
    public function login($email, $senha)
    {

        $sql = $this->pdo->prepare(
            "SELECT * FROM usuarios WHERE email = :email"
        );

        $sql->bindValue(":email", $email);
        $sql->execute();

        $usuario = $sql->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {

            if (password_verify($senha, $usuario['senha'])) {
                return $usuario;
            }
        }

        return false;
    }

    // Lista todos os usuários
    public function listarUsuarios()
    {
        $stmt = $this->pdo->query("SELECT * FROM usuarios ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retorna um usuário pelo ID
    public function obterUsuario($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Adiciona um novo usuário
    public function adicionarUsuario($nome, $email, $senha)
    {
        // Senha em hash para segurança
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");
        return $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senhaHash
        ]);
    }

    // Atualiza um usuário existente
    public function atualizarUsuario($id, $nome, $email, $senha = null)
    {
        if ($senha) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nome = :nome, email = :email, senha = :senha WHERE id = :id");
            return $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'senha' => $senhaHash,
                'id' => $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id");
            return $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'id' => $id
            ]);
        }
    }

    public function buscarUsuarioPorId($id)
    {

        $sql = $this->pdo->prepare(
            "SELECT * FROM usuarios WHERE id = :id"
        );

        $sql->bindValue(":id", $id);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    // Deleta um usuário pelo ID
    public function deletarUsuario($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
