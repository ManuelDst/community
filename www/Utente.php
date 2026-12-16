<?php
class Utente
{
    private int $id;
    private string $username;

    public function __construct(int $id, string $username)
    {
        $this->id = $id;
        $this->username = $username;
    }

    public function getId(): int { return $this->id; }
    public function getUsername(): string { return $this->username; }

    // Restituisce false se il nome utente esiste già
    public static function registra(PDO $pdo, string $username, string $password): bool
    {
        try {
            $stmt = $pdo->prepare("INSERT INTO utenti (username, password) VALUES (:u, :p)");
            $stmt->execute([
                ':u' => $username,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    // Restituisce l'utente se le credenziali sono corrette, altrimenti null
    public static function verifica(PDO $pdo, string $username, string $password): ?self
    {
        $stmt = $pdo->prepare("SELECT id, username, password FROM utenti WHERE username = :u");
        $stmt->execute([':u' => $username]);
        $riga = $stmt->fetch();

        if ($riga && password_verify($password, $riga['password'])) {
            return new self((int)$riga['id'], $riga['username']);
        }
        return null;
    }
}