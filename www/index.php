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
        <div class="banner-dentro">
            <div class="avatar">J</div>
            <div>
                <h1>r/JuveCommunity</h1>
                <p>Pareri sui giocatori della Juventus, di oggi e di ieri</p>
            </div>
            <a href="<?= $utenteId !== null ? 'inserisci.php' : 'login.php' ?>" class="btn-crea">+ Crea un post</a>
        </div>
    </header>

    <div class="layout">
        <section class="feed">
            <?php if (count($posts) === 0): ?>
                <div class="vuoto">Ancora nessun post. Scrivi tu il primo!</div>
            <?php endif; ?>

            <?php foreach ($posts as $p): ?>
                <article class="post" id="post-<?= $p->getId() ?>">
                    <div class="rail">
                        <?php if ($utenteId !== null): ?>
                            <form method="post" action="vota.php">
                                <input type="hidden" name="id" value="<?= $p->getId() ?>">
                                <button type="submit" name="voto" value="su"
                                        class="voto <?= $p->getMioVoto() === 1 ? 'su-attivo' : '' ?>"
                                        title="Pollice su">
                                    <span class="ico">👍</span><span class="num"><?= $p->getVotiSu() ?></span>
                                </button>
                                <button type="submit" name="voto" value="giu"
                                        class="voto <?= $p->getMioVoto() === -1 ? 'giu-attivo' : '' ?>"
                                        title="Pollice giù">
                                    <span class="ico">👎</span><span class="num"><?= $p->getVotiGiu() ?></span>
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="voto-lettura"><span class="ico">👍</span><span class="num"><?= $p->getVotiSu() ?></span></div>
                            <div class="voto-lettura"><span class="ico">👎</span><span class="num"><?= $p->getVotiGiu() ?></span></div>
                        <?php endif; ?>
                    </div>

                    <div class="corpo">
                        <div class="post-meta">
                            <span class="flair ruolo"><?= htmlspecialchars($p->getRuolo()) ?></span>
                            <span class="flair periodo"><?= htmlspecialchars($p->getPeriodo()) ?></span>
                            <span class="autore">u/<?= htmlspecialchars($p->getAutore() ?? 'admin') ?> · <?= $p->getDataFormattata() ?></span>
                        </div>

                        <h2 class="post-titolo"><?= htmlspecialchars($p->getGiocatore()) ?></h2>
                        <p class="post-testo"><?= nl2br(htmlspecialchars($p->getParere())) ?></p>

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
                <div class="box-testa">Info community</div>
                <div class="box-corpo">
                    <p>Qui si discute dei giocatori della Juventus, del presente e del passato. Scegli un giocatore, racconta la sua carriera o una singola annata e dì la tua.</p>
                    <p class="conteggio"><strong><?= count($posts) ?></strong> post</p>
                    <a href="<?= $utenteId !== null ? 'inserisci.php' : 'login.php' ?>" class="btn-link pieno">Crea un post</a>
                </div>
            </div>
            <div class="box">
                <div class="box-testa">Regole</div>
                <div class="box-corpo">
                    <ol>
                        <li>Rispetta gli altri tifosi.</li>
                        <li>Resta in tema: solo giocatori della Juventus.</li>
                        <li>Niente spam.</li>
                    </ol>
                </div>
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