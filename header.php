<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<header class="main-header">

    <div class="header-container">

        <div class="logo">
            <h2>Sistema de Usuários</h2>
        </div>

        <nav class="menu">

            <a href="usuarios.php">Usuários</a>

            <?php if(isset($_SESSION['usuario'])): ?>
                <span class="user-name">
                    <?php echo $_SESSION['usuario']; ?>
                </span>

                <a href="logout.php" class="logout-btn">Sair</a>
            <?php endif; ?>

        </nav>

    </div>

</header>