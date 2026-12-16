<?php
require 'auth.php';
require 'db.php';
require 'Utente.php';

if (utenteLoggato()) {
    header('Location: index.php');
    exit;
}

$messaggio = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $conferma = $_POST['conferma'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $messaggio = 'Il nome utente deve avere 3-50 caratteri: lettere, numeri o underscore.';
        $tipo = 'errore';
    } elseif (strlen($password) < 8) {
        $messaggio = 'La password deve avere almeno 8 caratteri.';
        $tipo = 'errore';
    } elseif ($password !== $conferma) {
        $messaggio = 'Le due password non coincidono.';
        $tipo = 'errore';
    } elseif (!Utente::registra($pdo, $username, $password)) {
        $messaggio = 'Nome utente già in uso, scegline un altro.';
        $tipo = 'errore';
    } else {
        header('Location: login.php?msg=registrato');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrazione - Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>REGISTRATI</h1>
        <p>Crea un account per entrare nella community</p>
    </header>

    <main class="stretto">
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <form method="post" action="registrazione.php">
            <label for="username">Nome utente</label>
            <input type="text" id="username" name="username" maxlength="50" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

            <label for="password">Password (minimo 8 caratteri)</label>
            <input type="password" id="password" name="password" required>

            <label for="conferma">Conferma password</label>
            <input type="password" id="conferma" name="conferma" required>

            <button type="submit">Registrati</button>
        </form>

        <p class="link-sotto">Hai già un account? <a href="login.php">Accedi</a></p>
    </main>
</body>
</html>