<?php require_once 'header.php'; ?>
<h1>Login</h1>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
        $error = "Inserisci email e password.";
    } else {
        // Verifica amministratore hardcoded
        if ($email === ADMIN_EMAIL && $pass === ADMIN_PASSWORD) {
            $_SESSION['utente_id'] = 0;       // ID fittizio admin
            $_SESSION['nome'] = 'Admin';
            $_SESSION['cognome'] = '';
            $_SESSION['email'] = $email;
            $_SESSION['ruolo'] = 'admin';
            redirect('admin.php');
        }

        // Utenti normali
        $stmt = $pdo->prepare("SELECT * FROM utenti WHERE email = ?");
        $stmt->execute([$email]);
        $utente = $stmt->fetch();
        if ($utente && password_verify($pass, $utente['password'])) {
            $_SESSION['utente_id'] = $utente['id'];
            $_SESSION['nome'] = $utente['nome'];
            $_SESSION['cognome'] = $utente['cognome'];
            $_SESSION['email'] = $utente['email'];
            $_SESSION['ruolo'] = $utente['ruolo'];
            redirect('index.php');
        } else {
            $error = "Credenziali non valide.";
        }
    }
}
?>
<form method="post">
    <label>Email: <input type="email" name="email" required></label>
    <label>Password: <input type="password" name="password" required></label>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <button type="submit">Accedi</button>
</form>
<p>Non hai un account? <a href="registrazione.php">Registrati</a></p>
<?php require_once 'footer.php'; ?>