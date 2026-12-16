<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Post.php';

$utenteId = (int)$_SESSION['utente_id'];
$errori = [];
$vietato = false;

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
$post = ($id !== false && $id > 0) ? Post::trova($pdo, $id, $utenteId) : null;

// Controllo di proprietà: vale sia per GET sia per POST
if ($post !== null && !$post->appartieneA($utenteId)) {
    $vietato = true;
    $post = null;
    http_response_code(403);
}

if ($post !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // L'autore resta quello della sessione, qualunque cosa arrivi dal form
    $modificato = Post::daForm($_POST, $id, $utenteId);
    $errori = $modificato->errori();

    if (!$errori) {
        $modificato->salva($pdo);
        header('Location: gestisci.php?msg=modificato');
        exit;
    }
    $post = $modificato;
}

$azione = 'modifica.php';
$bottone = 'Salva';
$idPost = $id;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifica post - r/JuveCommunity</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>MODIFICA POST</h1>
        <p>Aggiorna il tuo parere</p>
    </header>

    <main>
        <?php if ($vietato): ?>
            <div class="messaggio errore">Non puoi modificare un post scritto da un altro utente.</div>
            <p><a href="gestisci.php">Torna alla gestione</a></p>
        <?php elseif ($post === null): ?>
            <div class="messaggio errore">Post non trovato.</div>
            <p><a href="gestisci.php">Torna alla gestione</a></p>
        <?php else: ?>
            <?php if ($errori): ?>
                <div class="messaggio errore"><?= htmlspecialchars(implode(' ', $errori)) ?></div>
            <?php endif; ?>

            <?php include 'form_post.php'; ?>
        <?php endif; ?>
    </main>
</body>
</html>