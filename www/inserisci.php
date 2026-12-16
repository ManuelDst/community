<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Post.php';

$messaggio = '';
$tipo = '';
$bozza = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // L'autore viene dalla sessione, non dal form
    $nuovo = Post::daForm($_POST, null, (int)$_SESSION['utente_id']);
    $errori = $nuovo->errori();

    if ($errori) {
        $messaggio = implode(' ', $errori);
        $tipo = 'errore';
        $bozza = $nuovo; // il form resta compilato
    } else {
        $nuovo->salva($pdo);
        $messaggio = 'Post pubblicato con successo!';
        $tipo = 'ok';
    }
}

$post = $bozza;
$azione = 'inserisci.php';
$bottone = 'Pubblica post';
$idPost = null;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestisci - r/JuveCommunity</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>GESTISCI I TUOI POST</h1>
        <p>Da qui puoi scrivere nuovi post, modificarli o eliminarli</p>
    </header>

    <main>
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <h2 class="titolo-form">➕ Scrivi un nuovo post</h2>
        <?php include 'form_post.php'; ?>

        <p class="azioni-extra">
            <a href="gestisci.php" class="btn-link">Modifica o elimina i post</a>
        </p>
    </main>
</body>
</html>