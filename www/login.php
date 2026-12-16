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

if (($_GET['msg'] ?? '') === 'accesso') {
    $messaggio = 'Devi effettuare l\'accesso per usare le funzioni di gestione.';
    $tipo = 'errore';
} elseif (($_GET['msg'] ?? '') === 'registrato') {
    $messaggio = 'Registrazione completata! Ora puoi accedere.';
    $tipo = 'ok';
} elseif (($_GET['msg'] ?? '') === 'logout') {
    $messaggio = 'Hai effettuato il logout.';
    $tipo = 'ok';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $utente = Utente::verifica($pdo, $username, $password);

    if ($utente !== null) {
        session_regenerate_id(true);
        $_SESSION['utente_id'] = $utente->getId();
        $_SESSION['username'] = $utente->getUsername();
        header('Location: inserisci.php');
        exit;
    }
    $messaggio = 'Nome utente o password errati.';
    $tipo = 'errore';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>LOGIN</h1>
        <p>Accedi per gestire i giocatori</p>
    </header>

    <main class="stretto">
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Nome utente</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Accedi</button>
        </form>

        <p class="link-sotto">Non hai un account? <a href="registrazione.php">Registrati</a></p>
    </main>
</body>
</html>