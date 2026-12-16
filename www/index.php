<?php
require 'auth.php';
require 'db.php';
require 'Post.php';

$utenteId = utenteLoggato() ? (int)$_SESSION['utente_id'] : null;
$posts = Post::tutti($pdo, $utenteId);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>r/JuveCommunity</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <header class="banner">
        <div class="banner-strisce"></div>
        <div class="banner-info">
            <div class="dentro">
                <div class="avatar">J</div>
                <div>
                    <h1>r/JuveCommunity</h1>
                    <p>Pareri sui giocatori della Juventus, di oggi e di ieri</p>
                </div>
            </div>
        </div>
    </header>

    <div class="layout">
        <section class="feed">
            <?php if (count($posts) === 0): ?>
                <div class="post"><p>Ancora nessun post. Scrivi tu il primo!</p></div>
            <?php endif; ?>

            <?php foreach ($posts as $p): ?>
                <article class="post" id="post-<?= $p->getId() ?>">
                    <div class="post-meta">
                        <span class="flair ruolo"><?= htmlspecialchars($p->getRuolo()) ?></span>
                        <span class="flair periodo"><?= htmlspecialchars($p->getPeriodo()) ?></span>
                        <span>Pubblicato da <strong>u/<?= htmlspecialchars($p->getAutore() ?? 'admin') ?></strong> · <?= $p->getDataFormattata() ?></span>
                    </div>

                    <h2 class="post-titolo"><?= htmlspecialchars($p->getGiocatore()) ?></h2>
                    <p class="post-testo"><?= nl2br(htmlspecialchars($p->getParere())) ?></p>

                    <div class="post-azioni">
                        <?php if ($utenteId !== null): ?>
                            <form method="post" action="vota.php" class="form-voti">
                                <input type="hidden" name="id" value="<?= $p->getId() ?>">
                                <button type="submit" name="voto" value="su"
                                        class="btn-voto <?= $p->getMioVoto() === 1 ? 'su-attivo' : '' ?>"
                                        title="Pollice su">👍 <?= $p->getVotiSu() ?></button>
                                <button type="submit" name="voto" value="giu"
                                        class="btn-voto <?= $p->getMioVoto() === -1 ? 'giu-attivo' : '' ?>"
                                        title="Pollice giù">👎 <?= $p->getVotiGiu() ?></button>
                            </form>
                        <?php else: ?>
                            <span class="voti-lettura">👍 <?= $p->getVotiSu() ?></span>
                            <span class="voti-lettura">👎 <?= $p->getVotiGiu() ?></span>
                        <?php endif; ?>

                        <details class="segnala">
                            <summary>⚑ Segnala un problema</summary>
                            <form class="form-segnala" onsubmit="return segnala(this);">
                                <label class="opzione"><input type="radio" name="motivo" value="spam" required> Spam</label>
                                <label class="opzione"><input type="radio" name="motivo" value="off topic"> Off topic</label>
                                <label class="opzione"><input type="radio" name="motivo" value="linguaggio non appropriato"> Linguaggio non appropriato</label>
                                <button type="submit">Invia segnalazione</button>
                            </form>
                            <p class="segnalato" hidden>✔ Grazie, abbiamo ricevuto la tua segnalazione.</p>
                        </details>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <aside class="sidebar">
            <div class="box">
                <h3>Info community</h3>
                <p>Qui si discute dei giocatori della Juventus, del presente e del passato. Scegli un giocatore, racconta la sua carriera o una singola annata e dì la tua.</p>
                <p class="conteggio"><strong><?= count($posts) ?></strong> post</p>
                <a href="<?= $utenteId !== null ? 'inserisci.php' : 'login.php' ?>" class="btn-link pieno">Crea un post</a>
            </div>
            <div class="box">
                <h3>Regole</h3>
                <ol>
                    <li>Rispetta gli altri tifosi.</li>
                    <li>Resta in tema: solo giocatori della Juventus.</li>
                    <li>Niente spam.</li>
                </ol>
            </div>
        </aside>
    </div>

    <script>
        // Segnalazione solo dimostrativa: non viene salvata né inviata
        function segnala(form) {
            form.hidden = true;
            form.nextElementSibling.hidden = false;
            return false;
        }
    </script>
</body>
</html>