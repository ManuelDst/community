<?php $pagina = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="navbar">
    <span class="logo">⚪⚫ r/JuveCommunity</span>
    <a href="index.php" class="<?= $pagina === 'index.php' ? 'attivo' : '' ?>">Home</a>

    <?php if (utenteLoggato()): ?>
        <a href="inserisci.php" class="<?= in_array($pagina, ['inserisci.php', 'gestisci.php', 'modifica.php'], true) ? 'attivo' : '' ?>">Gestisci</a>
        <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
    <?php else: ?>
        <a href="login.php" class="<?= $pagina === 'login.php' ? 'attivo' : '' ?>">Login</a>
        <a href="registrazione.php" class="<?= $pagina === 'registrazione.php' ? 'attivo' : '' ?>">Registrati</a>
    <?php endif; ?>
</nav>