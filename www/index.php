<?php
require 'auth.php';
require 'db.php';
require 'Giocatore.php';

$utenteId = utenteLoggato() ? (int)$_SESSION['utente_id'] : null;
$giocatori = Giocatore::tutti($pdo, $utenteId);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Community Juventus</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="titolo">
        <h1>COMMUNITY JUVENTUS</h1>
        <p>I giocatori che hanno fatto la storia bianconera</p>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nome</th>
                    <th>Ruolo</th>
                    <th>Descrizione</th>
                    <th>Inserito da</th>
                    <th>Voti</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($giocatori as $g): ?>
                    <tr id="giocatore-<?= $g->getId() ?>">
                        <td class="numero"><?= $g->getNumeroMaglia() ?></td>
                        <td><?= htmlspecialchars($g->getNome()) ?></td>
                        <td><?= htmlspecialchars($g->getRuolo()) ?></td>
                        <td><?= htmlspecialchars($g->getDescrizione()) ?></td>
                        <td><?= htmlspecialchars($g->getAutore() ?? '—') ?></td>
                        <td>
                            <?php if ($utenteId !== null): ?>
                                <form method="post" action="vota.php" class="form-voti">
                                    <input type="hidden" name="id" value="<?= $g->getId() ?>">
                                    <button type="submit" name="voto" value="su"
                                            class="btn-voto <?= $g->getMioVoto() === 1 ? 'su-attivo' : '' ?>"
                                            title="Pollice su">👍 <?= $g->getVotiSu() ?></button>
                                    <button type="submit" name="voto" value="giu"
                                            class="btn-voto <?= $g->getMioVoto() === -1 ? 'giu-attivo' : '' ?>"
                                            title="Pollice giù">👎 <?= $g->getVotiGiu() ?></button>
                                </form>
                            <?php else: ?>
                                <span class="voti-lettura">👍 <?= $g->getVotiSu() ?> &nbsp; 👎 <?= $g->getVotiGiu() ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>