<?php
class Voto
{
    public const SU = 1;
    public const GIU = -1;

    // Nessun voto: lo inserisce. Stesso voto: lo rimuove. Voto opposto: lo aggiorna.
    public static function esprimi(PDO $pdo, int $giocatoreId, int $utenteId, int $valore): void
    {
        if ($valore !== self::SU && $valore !== self::GIU) {
            throw new InvalidArgumentException('Valore del voto non valido.');
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                "SELECT valore FROM voti
                 WHERE giocatore_id = :g AND utente_id = :u
                 FOR UPDATE"
            );
            $stmt->execute([':g' => $giocatoreId, ':u' => $utenteId]);
            $attuale = $stmt->fetchColumn();

            if ($attuale === false) {
                $ins = $pdo->prepare(
                    "INSERT INTO voti (giocatore_id, utente_id, valore) VALUES (:g, :u, :v)"
                );
                $ins->execute([':g' => $giocatoreId, ':u' => $utenteId, ':v' => $valore]);
            } elseif ((int)$attuale === $valore) {
                $del = $pdo->prepare("DELETE FROM voti WHERE giocatore_id = :g AND utente_id = :u");
                $del->execute([':g' => $giocatoreId, ':u' => $utenteId]);
            } else {
                $upd = $pdo->prepare(
                    "UPDATE voti SET valore = :v WHERE giocatore_id = :g AND utente_id = :u"
                );
                $upd->execute([':v' => $valore, ':g' => $giocatoreId, ':u' => $utenteId]);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}