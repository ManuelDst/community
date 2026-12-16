<?php
class Post
{
    public const RUOLI = ['Portiere', 'Difensore', 'Centrocampista', 'Attaccante'];
    public const ANNO_MIN = 1897;

    private ?int $id;
    private string $giocatore;
    private string $ruolo;
    private ?int $annoInizio;
    private ?int $annoFine;
    private string $parere;
    private ?int $utenteId;
    private ?string $autore;
    private ?string $creatoIl;
    private int $votiSu;
    private int $votiGiu;
    private ?int $mioVoto;

    // Costruttore: riceve la riga (array associativo) restituita dalla query
    public function __construct(array $riga)
    {
        $this->id = isset($riga['id']) ? (int)$riga['id'] : null;
        $this->giocatore = trim($riga['giocatore'] ?? '');
        $this->ruolo = $riga['ruolo'] ?? '';
        $this->annoInizio = (isset($riga['anno_inizio']) && $riga['anno_inizio'] !== '') ? (int)$riga['anno_inizio'] : null;
        $this->annoFine = (isset($riga['anno_fine']) && $riga['anno_fine'] !== '') ? (int)$riga['anno_fine'] : null;
        $this->parere = trim($riga['parere'] ?? '');
        $this->utenteId = isset($riga['utente_id']) ? (int)$riga['utente_id'] : null;
        $this->autore = $riga['autore'] ?? null;
        $this->creatoIl = $riga['creato_il'] ?? null;
        $this->votiSu = (int)($riga['voti_su'] ?? 0);
        $this->votiGiu = (int)($riga['voti_giu'] ?? 0);
        $this->mioVoto = isset($riga['mio_voto']) ? (int)$riga['mio_voto'] : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getGiocatore(): string { return $this->giocatore; }
    public function getRuolo(): string { return $this->ruolo; }
    public function getAnnoInizio(): ?int { return $this->annoInizio; }
    public function getAnnoFine(): ?int { return $this->annoFine; }
    public function getParere(): string { return $this->parere; }
    public function getUtenteId(): ?int { return $this->utenteId; }
    public function getAutore(): ?string { return $this->autore; }
    public function getVotiSu(): int { return $this->votiSu; }
    public function getVotiGiu(): int { return $this->votiGiu; }
    public function getMioVoto(): ?int { return $this->mioVoto; }

    // Entrambi gli anni null = carriera completa alla Juventus
    public function isCarriera(): bool
    {
        return $this->annoInizio === null && $this->annoFine === null;
    }

    // Testo del periodo da mostrare a schermo
    public function getPeriodo(): string
    {
        if ($this->isCarriera()) {
            return 'Carriera alla Juventus';
        }
        if ($this->annoInizio === $this->annoFine) {
            return 'Anno ' . $this->annoInizio;
        }
        return $this->annoInizio . ' – ' . $this->annoFine;
    }

    public function getDataFormattata(): string
    {
        return $this->creatoIl ? date('d/m/Y', strtotime($this->creatoIl)) : '';
    }

    public function getAnteprima(int $max = 90): string
    {
        return mb_strlen($this->parere) > $max
            ? mb_substr($this->parere, 0, $max) . '...'
            : $this->parere;
    }

    public function appartieneA(?int $utenteId): bool
    {
        return $utenteId !== null && $this->utenteId === $utenteId;
    }

    public function errori(): array
    {
        $errori = [];
        $annoMax = (int)date('Y');

        if ($this->giocatore === '' || mb_strlen($this->giocatore) > 100) {
            $errori[] = 'Inserisci nome e cognome del giocatore (massimo 100 caratteri).';
        }
        if (!in_array($this->ruolo, self::RUOLI, true)) {
            $errori[] = 'Ruolo non valido.';
        }
        if (!$this->isCarriera()) {
            if ($this->annoInizio === null || $this->annoFine === null
                || $this->annoInizio < self::ANNO_MIN || $this->annoInizio > $annoMax
                || $this->annoFine < self::ANNO_MIN || $this->annoFine > $annoMax) {
                $errori[] = 'Gli anni devono essere compresi tra ' . self::ANNO_MIN . ' e ' . $annoMax . '.';
            } elseif ($this->annoFine < $this->annoInizio) {
                $errori[] = "L'anno di fine non può essere precedente a quello di inizio.";
            }
        }
        if ($this->parere === '' || mb_strlen($this->parere) > 2000) {
            $errori[] = 'Scrivi il tuo parere (massimo 2000 caratteri).';
        }
        return $errori;
    }

    public static function daRiga(array $r): self
    {
        return new self($r);
    }

    // L'autore NON viene dal form: lo passa la pagina prendendolo dalla sessione
    public static function daForm(array $post, ?int $id = null, ?int $utenteId = null): self
    {
        $inizio = null;
        $fine = null;

        if (($post['periodo'] ?? 'carriera') === 'annate') {
            $inizio = filter_var($post['anno_inizio'] ?? '', FILTER_VALIDATE_INT);
            $fine = filter_var($post['anno_fine'] ?? '', FILTER_VALIDATE_INT);
            // 0 = valore non valido, viene segnalato da errori()
            $inizio = $inizio === false ? 0 : $inizio;
            $fine = $fine === false ? 0 : $fine;
        }

        return new self([
            'id' => $id,
            'giocatore' => $post['giocatore'] ?? '',
            'ruolo' => $post['ruolo'] ?? '',
            'anno_inizio' => $inizio,
            'anno_fine' => $fine,
            'parere' => $post['parere'] ?? '',
            'utente_id' => $utenteId,
        ]);
    }

    // Query base: autore, totali dei voti e voto dell'utente collegato (se presente)
    private const SELECT_BASE =
        "SELECT p.*, u.username AS autore,
            (SELECT COUNT(*) FROM voti v WHERE v.post_id = p.id AND v.valore = 1)  AS voti_su,
            (SELECT COUNT(*) FROM voti v WHERE v.post_id = p.id AND v.valore = -1) AS voti_giu,
            (SELECT v.valore FROM voti v WHERE v.post_id = p.id AND v.utente_id = :uid) AS mio_voto
         FROM post p
         LEFT JOIN utenti u ON u.id = p.utente_id";

    /** @return Post[] */
    public static function tutti(PDO $pdo, ?int $utenteCorrente = null): array
    {
        $stmt = $pdo->prepare(self::SELECT_BASE . " ORDER BY p.creato_il DESC, p.id DESC");
        $stmt->execute([':uid' => $utenteCorrente]);
        return array_map(fn($riga) => new self($riga), $stmt->fetchAll());
    }

    public static function trova(PDO $pdo, int $id, ?int $utenteCorrente = null): ?self
    {
        $stmt = $pdo->prepare(self::SELECT_BASE . " WHERE p.id = :id");
        $stmt->execute([':id' => $id, ':uid' => $utenteCorrente]);
        $riga = $stmt->fetch();
        return $riga ? new self($riga) : null;
    }

    // Senza id fa un INSERT, con id fa un UPDATE solo se il post è dell'utente
    public function salva(PDO $pdo): void
    {
        if ($this->utenteId === null) {
            throw new LogicException('Autore mancante.');
        }

        $dati = [
            ':giocatore' => $this->giocatore,
            ':ruolo' => $this->ruolo,
            ':inizio' => $this->annoInizio,
            ':fine' => $this->annoFine,
            ':parere' => $this->parere,
            ':uid' => $this->utenteId,
        ];

        if ($this->id === null) {
            $stmt = $pdo->prepare(
                "INSERT INTO post (giocatore, ruolo, anno_inizio, anno_fine, parere, utente_id)
                 VALUES (:giocatore, :ruolo, :inizio, :fine, :parere, :uid)"
            );
            $stmt->execute($dati);
            $this->id = (int)$pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare(
                "UPDATE post
                 SET giocatore = :giocatore, ruolo = :ruolo, anno_inizio = :inizio,
                     anno_fine = :fine, parere = :parere
                 WHERE id = :id AND utente_id = :uid"
            );
            $dati[':id'] = $this->id;
            $stmt->execute($dati);
        }
    }

    // Elimina solo se il post appartiene all'utente
    public static function elimina(PDO $pdo, int $id, int $utenteId): bool
    {
        $stmt = $pdo->prepare("DELETE FROM post WHERE id = :id AND utente_id = :uid");
        $stmt->execute([':id' => $id, ':uid' => $utenteId]);
        return $stmt->rowCount() > 0;
    }
}