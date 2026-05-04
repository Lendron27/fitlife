<?php
require_once 'functions.php';
if (!isLoggedIn()) redirect('login.php');

$pren_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM prenotazioni WHERE id = ? AND utente_id = ?");
$stmt->execute([$pren_id, $_SESSION['utente_id']]);
$_SESSION['msg'] = "Prenotazione annullata.";
redirect('profilo.php');
?>