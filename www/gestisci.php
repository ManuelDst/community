<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Giocatore.php';

$utenteId = (int)$_SESSION['utente_id'];
$messaggio = '';
$tipo = '';

if (($_GET['msg'] ?? '') === 'modificato') {
    $messaggio = 'Giocatore modificato con successo.';
    $tipo = 'ok';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        $messaggio = 'Richiesta non valida.';
        $tipo = 'errore';
    } elseif (Giocatore::elimina($pdo, $id, $utenteId)) {
        $messaggio = 'Giocatore eliminato con successo.';
        $tipo = 'ok';
    } else {
        $messaggio = 'Impossibile eliminare: il giocatore non esiste o non è tuo.';
        $tipo = 'errore';
    }
}

$giocatori = Giocatore::tutti($pdo);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestisci giocatori - Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>MODIFICA O ELIMINA</h1>
        <p>Puoi modificare o eliminare solo i giocatori inseriti da te</p>
    </header>

    <main>
        <?php if ($messaggio): ?>
            <div class="messaggio <?= $tipo ?>"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <?php if (count($giocatori) === 0): ?>
            <p>Non ci sono giocatori.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nome</th>
                        <th>Ruolo</th>
                        <th>Descrizione</th>
                        <th>Inserito da</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($giocatori as $g): ?>
                        <tr>
                            <td class="numero"><?= $g->getNumeroMaglia() ?></td>
                            <td><?= htmlspecialchars($g->getNome()) ?></td>
                            <td><?= htmlspecialchars($g->getRuolo()) ?></td>
                            <td><?= htmlspecialchars($g->getDescrizione()) ?></td>
                            <td><?= htmlspecialchars($g->getAutore() ?? '—') ?></td>
                            <td>
                                <?php if ($g->appartieneA($utenteId)): ?>
                                    <div class="azioni">
                                        <a href="modifica.php?id=<?= $g->getId() ?>" class="btn-modifica">Modifica</a>
                                        <form method="post" action="gestisci.php" class="form-elimina"
                                              onsubmit="return confirm('Vuoi davvero eliminare <?= htmlspecialchars(addslashes($g->getNome()), ENT_QUOTES) ?>?');">
                                            <input type="hidden" name="id" value="<?= $g->getId() ?>">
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