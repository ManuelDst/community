<?php
class Voto
{
    public const SU = 1;
    public const GIU = -1;

    // Nessun voto: lo inserisce. Stesso voto: lo rimuove. Voto opposto: lo aggiorna.
    public static function esprimi(PDO $pdo, int $postId, int $utenteId, int $valore): void
    {
        if ($valore !== self::SU && $valore !== self::GIU) {
            throw new InvalidArgumentException('Valore del voto non valido.');
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                "SELECT valore FROM voti
                 WHERE post_id = :p AND utente_id = :u
                 FOR UPDATE"
            );
            $stmt->execute([':p' => $postId, ':u' => $utenteId]);
            $attuale = $stmt->fetchColumn();

            if ($attuale === false) {
                $ins = $pdo->prepare(
                    "INSERT INTO voti (post_id, utente_id, valore) VALUES (:p, :u, :v)"
                );
                $ins->execute([':p' => $postId, ':u' => $utenteId, ':v' => $valore]);
            } elseif ((int)$attuale === $valore) {
                $del = $pdo->prepare("DELETE FROM voti WHERE post_id = :p AND utente_id = :u");
                $del->execute([':p' => $postId, ':u' => $utenteId]);
            } else {
                $upd = $pdo->prepare(
                    "UPDATE voti SET valore = :v WHERE post_id = :p AND utente_id = :u"
                );
                $upd->execute([':v' => $valore, ':p' => $postId, ':u' => $utenteId]);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}