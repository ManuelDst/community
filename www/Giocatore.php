<?php
class Giocatore
{
    public const RUOLI = ['Portiere', 'Difensore', 'Centrocampista', 'Attaccante'];

    private ?int $id;
    private string $nome;
    private string $ruolo;
    private int $numeroMaglia;
    private string $descrizione;
    private ?int $utenteId;
    private ?string $autore;
    private int $votiSu;
    private int $votiGiu;
    private ?int $mioVoto;

    // Costruttore: riceve la riga (array associativo) restituita dalla query
    public function __construct(array $riga)
    {
        $this->id = isset($riga['id']) ? (int)$riga['id'] : null;
        $this->nome = trim($riga['nome'] ?? '');
        $this->ruolo = $riga['ruolo'] ?? '';
        $this->numeroMaglia = (int)($riga['numero_maglia'] ?? 0);
        $this->descrizione = trim($riga['descrizione'] ?? '');
        $this->utenteId = isset($riga['utente_id']) ? (int)$riga['utente_id'] : null;
        $this->autore = $riga['autore'] ?? null;
        $this->votiSu = (int)($riga['voti_su'] ?? 0);
        $this->votiGiu = (int)($riga['voti_giu'] ?? 0);
        $this->mioVoto = isset($riga['mio_voto']) ? (int)$riga['mio_voto'] : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getRuolo(): string { return $this->ruolo; }
    public function getNumeroMaglia(): int { return $this->numeroMaglia; }
    public function getDescrizione(): string { return $this->descrizione; }
    public function getUtenteId(): ?int { return $this->utenteId; }
    public function getAutore(): ?string { return $this->autore; }
    public function getVotiSu(): int { return $this->votiSu; }
    public function getVotiGiu(): int { return $this->votiGiu; }
    public function getMioVoto(): ?int { return $this->mioVoto; }

    public function appartieneA(?int $utenteId): bool
    {
        return $utenteId !== null && $this->utenteId === $utenteId;
    }

    public function errori(): array
    {
        $errori = [];
        if ($this->nome === '' || mb_strlen($this->nome) > 100) {
            $errori[] = 'Il nome è obbligatorio (massimo 100 caratteri).';
        }
        if (!in_array($this->ruolo, self::RUOLI, true)) {
            $errori[] = 'Ruolo non valido.';
        }
        if ($this->numeroMaglia < 1 || $this->numeroMaglia > 99) {
            $errori[] = 'Il numero di maglia deve essere tra 1 e 99.';
        }
        if ($this->descrizione === '') {
            $errori[] = 'La descrizione è obbligatoria.';
        }
        return $errori;
    }

    public static function daRiga(array $r): self
    {
        return new self($r);
    }

    public static function daForm(array $post, ?int $id = null, ?int $utenteId = null): self
    {
        return new self([
            'id' => $id,
            'nome' => $post['nome'] ?? '',
            'ruolo' => $post['ruolo'] ?? '',
            'numero_maglia' => $post['numero_maglia'] ?? 0,
            'descrizione' => $post['descrizione'] ?? '',
            'utente_id' => $utenteId,
        ]);
    }

    // Query base: autore, totali dei voti e voto dell'utente collegato (se presente)
    private const SELECT_BASE =
        "SELECT g.*, u.username AS autore,
            (SELECT COUNT(*) FROM voti v WHERE v.giocatore_id = g.id AND v.valore = 1)  AS voti_su,
            (SELECT COUNT(*) FROM voti v WHERE v.giocatore_id = g.id AND v.valore = -1) AS voti_giu,
            (SELECT v.valore FROM voti v WHERE v.giocatore_id = g.id AND v.utente_id = :uid) AS mio_voto
         FROM giocatori g
         LEFT JOIN utenti u ON u.id = g.utente_id";

    /** @return Giocatore[] */
    public static function tutti(PDO $pdo, ?int $utenteCorrente = null): array
    {
        $stmt = $pdo->prepare(self::SELECT_BASE . " ORDER BY g.id DESC");
        $stmt->execute([':uid' => $utenteCorrente]);
        return array_map(fn($riga) => new self($riga), $stmt->fetchAll());
    }

    public static function trova(PDO $pdo, int $id, ?int $utenteCorrente = null): ?self
    {
        $stmt = $pdo->prepare(self::SELECT_BASE . " WHERE g.id = :id");
        $stmt->execute([':id' => $id, ':uid' => $utenteCorrente]);
        $riga = $stmt->fetch();
        return $riga ? new self($riga) : null;
    }

    public function salva(PDO $pdo): void
    {
        if ($this->utenteId === null) {
            throw new LogicException('Autore mancante.');
        }

        if ($this->id === null) {
            $stmt = $pdo->prepare(
                "INSERT INTO giocatori (nome, ruolo, numero_maglia, descrizione, utente_id)
                 VALUES (:nome, :ruolo, :numero, :descrizione, :uid)"
            );
            $stmt->execute([
                ':nome' => $this->nome,
                ':ruolo' => $this->ruolo,
                ':numero' => $this->numeroMaglia,
                ':descrizione' => $this->descrizione,
                ':uid' => $this->utenteId,
            ]);
            $this->id = (int)$pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare(
                "UPDATE giocatori
                 SET nome = :nome, ruolo = :ruolo, numero_maglia = :numero, descrizione = :descrizione
                 WHERE id = :id AND utente_id = :uid"
            );
            $stmt->execute([
                ':nome' => $this->nome,
                ':ruolo' => $this->ruolo,
                ':numero' => $this->numeroMaglia,
                ':descrizione' => $this->descrizione,
                ':id' => $this->id,
                ':uid' => $this->utenteId,
            ]);
        }
    }

    public static function elimina(PDO $pdo, int $id, int $utenteId): bool
    {
        $stmt = $pdo->prepare("DELETE FROM giocatori WHERE id = :id AND utente_id = :uid");
        $stmt->execute([':id' => $id, ':uid' => $utenteId]);
        return $stmt->rowCount() > 0;
    }
}