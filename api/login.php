<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

$input = getJsonInput();
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    jsonResponse(false, null, 'Email e password obbligatorie', 422);
}

// Amministratore hardcoded
if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
    $_SESSION['utente_id'] = 0;
    $_SESSION['nome'] = 'Admin';
    $_SESSION['cognome'] = '';
    $_SESSION['email'] = $email;
    $_SESSION['ruolo'] = 'admin';
    jsonResponse(true, ['ruolo' => 'admin'], 'Login amministratore effettuato');
}

// Utenti normali
$stmt = $pdo->prepare("SELECT * FROM utenti WHERE email = ?");
$stmt->execute([$email]);
$utente = $stmt->fetch();

if ($utente && password_verify($password, $utente['password'])) {
    $_SESSION['utente_id'] = $utente['id'];
    $_SESSION['nome'] = $utente['nome'];
    $_SESSION['cognome'] = $utente['cognome'];
    $_SESSION['email'] = $utente['email'];
    $_SESSION['ruolo'] = $utente['ruolo'];
    jsonResponse(true, ['ruolo' => $utente['ruolo']], 'Login effettuato');
}

jsonResponse(false, null, 'Credenziali non valide', 401);
?>