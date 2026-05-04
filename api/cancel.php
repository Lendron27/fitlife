<?php
require_once 'functions.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

$input = getJsonInput();
$pren_id = intval($input['prenotazione_id'] ?? 0);

$stmt = $pdo->prepare("SELECT id FROM prenotazioni WHERE id = ? AND utente_id = ?");
$stmt->execute([$pren_id, $_SESSION['utente_id']]);
if (!$stmt->fetch()) {
    jsonResponse(false, null, 'Prenotazione non trovata o non autorizzata', 404);
}

$pdo->prepare("DELETE FROM prenotazioni WHERE id = ?")->execute([$pren_id]);
jsonResponse(true, null, 'Prenotazione annullata');
?>