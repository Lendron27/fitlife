<?php require_once 'header.php';
if (!isLoggedIn()) redirect('login.php');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vecchia = $_POST['vecchia'] ?? '';
    $nuova = $_POST['nuova'] ?? '';
    $conferma = $_POST['conferma'] ?? '';

    $stmt = $pdo->prepare("SELECT password FROM utenti WHERE id = ?");
    $stmt->execute([$_SESSION['utente_id']]);
    $utente = $stmt->fetch();

    if (!password_verify($vecchia, $utente['password'])) {
        $msg = "Vecchia password errata.";
    } elseif ($nuova !== $conferma) {
        $msg = "Le nuove password non coincidono.";
    } elseif (strlen($nuova) < 6) {
        $msg = "Nuova password troppo corta.";
    } else {
        $hash = password_hash($nuova, PASSWORD_BCRYPT);
        $upd = $pdo->prepare("UPDATE utenti SET password = ? WHERE id = ?");
        $upd->execute([$hash, $_SESSION['utente_id']]);
        $msg = "Password aggiornata con successo!";
    }
}
?>
<h1>Cambia password</h1>
<form method="post">
    <label>Vecchia password: <input type="password" name="vecchia" required></label>
    <label>Nuova password: <input type="password" name="nuova" required></label>
    <label>Conferma nuova password: <input type="password" name="conferma" required></label>
    <?php if ($msg): ?><p class="msg"><?php echo $msg; ?></p><?php endif; ?>
    <button type="submit">Aggiorna</button>
</form>
<p><a href="profilo.php">Torna al profilo</a></p>
<?php require_once 'footer.php'; ?>