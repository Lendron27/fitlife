<?php
require_once 'functions.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

$input = getJsonInput();
$corso_id = intval($input['corso_id'] ?? 0);

if ($corso_id <= 0) {
    jsonResponse(false, null, 'ID corso non valido', 422);
}

// Controllo esistenza corso
$corso = $pdo->prepare("SELECT id FROM corsi WHERE id = ?");
$corso->execute([$corso_id]);
if (!$corso->fetch()) {
    jsonResponse(false, null, 'Corso inesistente', 404);
}

// Disponibilità
$disponibili = postiDisponibili($pdo, $corso_id);
if ($disponibili <= 0) {
    jsonResponse(false, null, 'Posti esauriti', 409);
}

// Doppia prenotazione
$check = $pdo->prepare("SELECT id FROM prenotazioni WHERE utente_id = ? AND corso_id = ?");
$check->execute([$_SESSION['utente_id'], $corso_id]);
if ($check->fetch()) {
    jsonResponse(false, null, 'Hai già prenotato questo corso', 409);
}

$stmt = $pdo->prepare("INSERT INTO prenotazioni (utente_id, corso_id) VALUES (?, ?)");
$stmt->execute([$_SESSION['utente_id'], $corso_id]);

jsonResponse(true, ['prenotazione_id' => $pdo->lastInsertId()], 'Prenotazione effettuata', 201);
?>