<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Post.php';

$utenteId = (int)$_SESSION['utente_id'];
$messaggio = '';
$tipo = '';

if (($_GET['msg'] ?? '') === 'modificato') {
    $messaggio = 'Post modificato con successo.';
    $tipo = 'ok';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        $messaggio = 'Richiesta non valida.';
        $tipo = 'errore';
    } elseif (Post::elimina($pdo, $id, $utenteId)) {
        $messaggio = 'Post eliminato con successo.';
        $tipo = 'ok';
    } else {
        $messaggio = 'Impossibile eliminare: il post non esiste o non è tuo.';
        $tipo = 'errore';
    }
}

$posts = Post::tutti($pdo, $utenteId);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestisci post - r/JuveCommunity</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>MODIFICA O ELIMINA</h1>
        <p>Puoi modificare o eliminare solo i post scritti da te</p>
    </header>

    <main>
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <?php if (count($posts) === 0): ?>
            <p>Non ci sono post.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Giocatore</th>
                        <th>Periodo</th>
                        <th>Parere</th>
                        <th>Autore</th>
                        <th>Data</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p->getGiocatore()) ?></strong><br>
                                <small><?= htmlspecialchars($p->getRuolo()) ?></small></td>
                            <td><?= htmlspecialchars($p->getPeriodo()) ?></td>
                            <td><?= htmlspecialchars($p->getAnteprima()) ?></td>
                            <td>u/<?= htmlspecialchars($p->getAutore() ?? 'admin') ?></td>
                            <td><?= $p->getDataFormattata() ?></td>
                            <td>
                                <?php if ($p->appartieneA($utenteId)): ?>
                                    <div class="azioni">
                                        <a href="modifica.php?id=<?= $p->getId() ?>" class="btn-modifica">Modifica</a>
                                        <form method="post" action="gestisci.php" class="form-elimina"
                                              onsubmit="return confirm('Vuoi davvero eliminare il post su <?= htmlspecialchars(addslashes($p->getGiocatore()), ENT_QUOTES) ?>?');">
                                            <input type="hidden" name="id" value="<?= $p->getId() ?>">
                                            <button type="submit" class="btn-elimina">Elimina</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="solo-lettura">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>