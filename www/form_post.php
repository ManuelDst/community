<?php
// Variabili attese: $post (Post|null), $azione, $bottone, $idPost (int|null)
$vGiocatore = $post ? $post->getGiocatore() : '';
$vRuolo = $post ? $post->getRuolo() : '';
$vCarriera = $post ? $post->isCarriera() : true;
$vInizio = ($post && $post->getAnnoInizio()) ? $post->getAnnoInizio() : '';
$vFine = ($post && $post->getAnnoFine()) ? $post->getAnnoFine() : '';
$vParere = $post ? $post->getParere() : '';
$annoMax = (int)date('Y');
?>
<form method="post" action="<?= htmlspecialchars($azione) ?>">
    <?php if ($idPost !== null): ?>
        <input type="hidden" name="id" value="<?= (int)$idPost ?>">
    <?php endif; ?>

    <label for="giocatore">Nome e cognome del giocatore</label>
    <input type="text" id="giocatore" name="giocatore" maxlength="100" required
           value="<?= htmlspecialchars($vGiocatore) ?>">

    <label for="ruolo">Ruolo</label>
    <select id="ruolo" name="ruolo" required>
        <?php foreach (Post::RUOLI as $r): ?>
            <option value="<?= $r ?>" <?= $r === $vRuolo ? 'selected' : '' ?>><?= $r ?></option>
        <?php endforeach; ?>
    </select>

    <label>Di cosa vuoi parlare?</label>
    <label class="opzione">
        <input type="radio" name="periodo" value="carriera" <?= $vCarriera ? 'checked' : '' ?>>
        Carriera completa alla Juventus
    </label>
    <label class="opzione">
        <input type="radio" name="periodo" value="annate" <?= !$vCarriera ? 'checked' : '' ?>>
        Alcune annate in particolare
    </label>

    <div id="anni" class="anni">
        <div>
            <label for="anno_inizio">Anno di inizio</label>
            <input type="number" id="anno_inizio" name="anno_inizio"
                   min="<?= Post::ANNO_MIN ?>" max="<?= $annoMax ?>" value="<?= $vInizio ?>">
        </div>
        <div>
            <label for="anno_fine">Anno di fine</label>
            <input type="number" id="anno_fine" name="anno_fine"
                   min="<?= Post::ANNO_MIN ?>" max="<?= $annoMax ?>" value="<?= $vFine ?>">
        </div>
        <p class="aiuto">Se inizio e fine coincidono parli di quell'anno soltanto.</p>
    </div>

    <label for="parere">Il tuo parere</label>
    <textarea id="parere" name="parere" rows="6" maxlength="2000" required><?= htmlspecialchars($vParere) ?></textarea>

    <button type="submit"><?= htmlspecialchars($bottone) ?></button>
    <?php if ($idPost !== null): ?>
        <a href="gestisci.php" class="annulla">Annulla</a>
    <?php endif; ?>
</form>

<script>
    (function () {
        var box = document.getElementById('anni');
        var campi = box.querySelectorAll('input');
        function aggiorna() {
            var annate = document.querySelector('input[name=periodo]:checked').value === 'annate';
            box.hidden = !annate;
            campi.forEach(function (c) { c.required = annate; });
        }
        document.querySelectorAll('input[name=periodo]').forEach(function (r) {
            r.addEventListener('change', aggiorna);
        });
        aggiorna();
    })();
</script>