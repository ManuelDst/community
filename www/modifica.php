<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Giocatore.php';

$utenteId = (int)$_SESSION['utente_id'];
$errori = [];
$vietato = false;

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
$giocatore = ($id !== false && $id > 0) ? Giocatore::trova($pdo, $id) : null;

// Controllo di proprietà: vale sia per GET sia per POST
if ($giocatore !== null && !$giocatore->appartieneA($utenteId)) {
    $vietato = true;
    $giocatore = null;
    http_response_code(403);
}

if ($giocatore !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // L'autore resta quello della sessione, qualunque cosa arrivi dal form
    $modificato = Giocatore::daForm($_POST, $id, $utenteId);
    $errori = $modificato->errori();

    if (!$errori) {
        $modificato->salva($pdo);
        header('Location: gestisci.php?msg=modificato');
        exit;
    }
    $giocatore = $modificato;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifica giocatore - Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>MODIFICA GIOCATORE</h1>
        <p>Aggiorna i dati del giocatore</p>
    </header>

    <main>
        <?php if ($vietato): ?>
            <div class="messaggio errore">Non puoi modificare un giocatore inserito da un altro utente.</div>
            <p><a href="gestisci.php">Torna alla gestione</a></p>
        <?php elseif ($giocatore === null): ?>
            <div class="messaggio errore">Giocatore non trovato.</div>
            <p><a href="gestisci.php">Torna alla gestione</a></p>
        <?php else: ?>
            <?php if ($errori): ?>
                <div class="messaggio errore"><?= htmlspecialchars(implode(' ', $errori)) ?></div>
            <?php endif; ?>

            <form method="post" action="modifica.php">
                <input type="hidden" name="id" value="<?= (int)$id ?>">

                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="100" required
                       value="<?= htmlspecialchars($giocatore->getNome()) ?>">

                <label for="ruolo">Ruolo</label>
                <select id="ruolo" name="ruolo" required>
                    <?php foreach (Giocatore::RUOLI as $r): ?>
                        <option value="<?= $r ?>" <?= $r === $giocatore->getRuolo() ? 'selected' : '' ?>><?= $r ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="numero_maglia">Numero di maglia</label>
                <input type="number" id="numero_maglia" name="numero_maglia" min="1" max="99" required
                       value="<?= $giocatore->getNumeroMaglia() ?>">

                <label for="descrizione">Descrizione</label>
                <textarea id="descrizione" name="descrizione" rows="5" required><?= htmlspecialchars($giocatore->getDescrizione()) ?></textarea>

                <button type="submit">Salva</button>
                <a href="gestisci.php" class="annulla">Annulla</a>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>