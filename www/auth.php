<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utenteLoggato(): bool
{
    return isset($_SESSION['utente_id']);
}

function richiediLogin(): void
{
    if (!utenteLoggato()) {
        header('Location: login.php?msg=accesso');
        exit;
    }
}