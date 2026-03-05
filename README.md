# Projeto CRUD PHP com PDO

## 📝 Objetivo

Este projeto tem como objetivo ensinar iniciantes a trabalhar com **PDO** em PHP para realizar operações **CRUD** (Criar, Ler, Atualizar e Excluir) de forma prática. A ideia é fornecer um exemplo completo e funcional, utilizando HTML, CSS e PHP, com conexão segura ao banco de dados.

---

## 📂 Estrutura de Arquivos

- `index.php`  
  Tela de **login** do sistema.

- `add-usuario.php`  
  Formulário utilizado para **adicionar ou editar** usuários.

- `usuarios.php`  
  Página de **listagem de usuários** cadastrados, com opções de edição e exclusão.

- `Usuario.php`  
  Classe que representa o **usuário** no sistema. Contém os métodos para manipular os dados no banco, utilizando **PDO**.

- `crud_php_bd.txt`  
  Script SQL para criar a **base de dados** e as tabelas necessárias para o funcionamento do sistema.

- Outros arquivos complementares:  
  - CSS e JS para estilização e interatividade.  

---

## ⚙️ Tecnologias Utilizadas

- **PHP** (com orientação a objetos)
- **PDO** (PHP Data Objects) para conexão segura ao banco de dados
- **MySQL** (ou MariaDB)
- **HTML5**
- **CSS3**
- (Opcional) **JavaScript** para interatividade no front-end

---

## 💡 Funcionalidades

1. **Autenticação de usuários**  
   Usuários podem fazer login para acessar o sistema.

2. **CRUD de usuários**  
   - Criar novos usuários  
   - Editar informações existentes  
   - Excluir usuários  
   - Listar todos os usuários cadastrados

3. **Segurança**  
   - Conexão com o banco utilizando PDO  
   - Evita SQL Injection com **prepared statements**

---

## 🏗️ Como Usar

1. **Importar o banco de dados**  
   Execute o script `crud_php_bd.txt` no seu servidor MySQL.

2. **Configurar a conexão**  
   Altere as credenciais de acesso ao banco no arquivo de conexão (geralmente `conexao.php` ou dentro da classe `Usuario.php`).

3. **Acessar o sistema**  
   Abra o arquivo `index.php` no seu navegador e faça login.

4. **Gerenciar usuários**  
   Após o login, você pode adicionar, editar, excluir e listar usuários.

---

## 📌 Observações

- Este projeto é **educacional** e ideal para quem está começando a trabalhar com PHP e PDO.
- Pode ser expandido para incluir funcionalidades como controle de permissões, páginas protegidas e melhorias no front-end.

- [Documentação PDO PHP](https://www.php.net/manual/pt_BR/book.pdo.php)
- [MySQL CREATE TABLE](https://dev.mysql.com/doc/refman/8.0/en/create-table.html)
- Boas práticas de **CRUD seguro com PDO**
