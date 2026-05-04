<?php
require_once 'functions.php';
if (!isAdmin()) redirect('login.php');

$id = $_GET['id'] ?? 0;
// Controlla prenotazioni attive
$occ = $pdo->prepare("SELECT COUNT(*) FROM prenotazioni WHERE corso_id = ?");
$occ->execute([$id]);
if ($occ->fetchColumn() > 0) {
    $_SESSION['msg'] = "Impossibile eliminare: ci sono prenotazioni attive.";
} else {
    $pdo->prepare("DELETE FROM corsi WHERE id = ?")->execute([$id]);
    $_SESSION['msg'] = "Corso eliminato.";
}
redirect('admin.php');
?>