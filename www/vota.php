<?php
require 'auth.php';
richiediLogin();
require 'db.php';
require 'Post.php';
require 'Voto.php';

// Accetta solo richieste POST: un voto non si esprime aprendo un link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$utenteId = (int)$_SESSION['utente_id'];
$postId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$voto = $_POST['voto'] ?? '';

$valori = ['su' => Voto::SU, 'giu' => Voto::GIU];

if ($postId === false || $postId < 1 || !isset($valori[$voto])) {
    http_response_code(400);
    die('Richiesta non valida.');
}

if (Post::trova($pdo, $postId) === null) {
    http_response_code(404);
    die('Post non trovato.');
}

// L'utente viene SEMPRE dalla sessione, mai dal form
Voto::esprimi($pdo, $postId, $utenteId, $valori[$voto]);

header('Location: index.php#post-' . $postId);
exit;