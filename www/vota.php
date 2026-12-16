<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Giocatore.php';
require 'Voto.php';

// Accetta solo richieste POST: un voto non si esprime aprendo un link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$utenteId = (int)$_SESSION['utente_id'];
$giocatoreId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$voto = $_POST['voto'] ?? '';

$valori = ['su' => Voto::SU, 'giu' => Voto::GIU];

if ($giocatoreId === false || $giocatoreId < 1 || !isset($valori[$voto])) {
    http_response_code(400);
    die('Richiesta non valida.');
}

if (Giocatore::trova($pdo, $giocatoreId) === null) {
    http_response_code(404);
    die('Giocatore non trovato.');
}

// L'utente viene SEMPRE dalla sessione, mai dal form
Voto::esprimi($pdo, $giocatoreId, $utenteId, $valori[$voto]);

header('Location: index.php#giocatore-' . $giocatoreId);
exit;