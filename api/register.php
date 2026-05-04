<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

$input = getJsonInput();
$nome = trim($input['nome'] ?? '');
$cognome = trim($input['cognome'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (empty($nome) || empty($cognome) || empty($email) || empty($password)) {
    jsonResponse(false, null, 'Tutti i campi sono obbligatori', 422);
}
if (strlen($password) < 6) {
    jsonResponse(false, null, 'Password troppo corta (min 6 caratteri)', 422);
}

// Verifica unicità email
$check = $pdo->prepare("SELECT id FROM utenti WHERE email = ?");
$check->execute([$email]);
if ($check->fetch()) {
    jsonResponse(false, null, 'Email già registrata', 409);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO utenti (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
$stmt->execute([$nome, $cognome, $email, $hash]);

jsonResponse(true, ['email' => $email], 'Registrazione completata', 201);
?>