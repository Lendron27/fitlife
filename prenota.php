<?php
require_once 'functions.php';
if (!isLoggedIn()) redirect('login.php');

$corso_id = $_GET['corso_id'] ?? 0;
$disponibili = postiDisponibili($pdo, $corso_id);
if ($disponibili <= 0) {
    $_SESSION['msg'] = "Posti esauriti.";
    redirect('corsi.php');
}

// Controllo doppia prenotazione
$check = $pdo->prepare("SELECT id FROM prenotazioni WHERE utente_id = ? AND corso_id = ?");
$check->execute([$_SESSION['utente_id'], $corso_id]);
if ($check->fetch()) {
    $_SESSION['msg'] = "Hai già prenotato questo corso.";
    redirect('corsi.php');
}

$stmt = $pdo->prepare("INSERT INTO prenotazioni (utente_id, corso_id) VALUES (?, ?)");
$stmt->execute([$_SESSION['utente_id'], $corso_id]);
$_SESSION['msg'] = "Prenotazione effettuata con successo!";
redirect('corsi.php');
?>