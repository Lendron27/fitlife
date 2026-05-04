<?php require_once 'header.php'; ?>
<h1>Registrazione</h1>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (empty($nome) || empty($cognome) || empty($email) || empty($pass)) {
        $error = "Tutti i campi sono obbligatori.";
    } elseif ($pass !== $pass2) {
        $error = "Le password non coincidono.";
    } elseif (strlen($pass) < 6) {
        $error = "Password troppo corta (min 6 caratteri).";
    } else {
        // Verifica email univoca
        $check = $pdo->prepare("SELECT id FROM utenti WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Email già registrata.";
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO utenti (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $cognome, $email, $hash]);
            $_SESSION['msg'] = "Registrazione completata! Accedi ora.";
            redirect('login.php');
        }
    }
}
?>
<form method="post">
    <label>Nome: <input type="text" name="nome" required></label>
    <label>Cognome: <input type="text" name="cognome" required></label>
    <label>Email: <input type="email" name="email" required></label>
    <label>Password: <input type="password" name="password" required></label>
    <label>Ripeti password: <input type="password" name="password2" required></label>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <button type="submit">Registrati</button>
</form>
<p>Hai già un account? <a href="login.php">Accedi</a></p>
<?php require_once 'footer.php'; ?>