<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Giocatore.php';

$messaggio = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $giocatore = Giocatore::daForm($_POST, null, (int)$_SESSION['utente_id']);
    $errori = $giocatore->errori();

    if ($errori) {
        $messaggio = implode(' ', $errori);
        $tipo = 'errore';
    } else {
        $giocatore->salva($pdo);
        $messaggio = 'Giocatore aggiunto con successo!';
        $tipo = 'ok';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestisci - Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>GESTISCI LA COMMUNITY</h1>
        <p>Da qui puoi aggiungere nuovi giocatori, modificarli o eliminarli</p>
    </header>

    <main>
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <form method="post" action="inserisci.php">
            <h2 class="titolo-form">➕ Aggiungi un nuovo giocatore</h2>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" maxlength="100" required>

            <label for="ruolo">Ruolo</label>
            <select id="ruolo" name="ruolo" required>
                <?php foreach (Giocatore::RUOLI as $r): ?>
                    <option value="<?= $r ?>"><?= $r ?></option>
                <?php endforeach; ?>
            </select>

            <label for="numero_maglia">Numero di maglia</label>
            <input type="number" id="numero_maglia" name="numero_maglia" min="1" max="99" required>

            <label for="descrizione">Descrizione</label>
            <textarea id="descrizione" name="descrizione" rows="5" required></textarea>

            <button type="submit">Aggiungi giocatore</button>
        </form>

        <p class="azioni-extra">
            <a href="gestisci.php" class="btn-link">Modifica o elimina giocatori</a>
        </p>
    </main>
</body>
</html>