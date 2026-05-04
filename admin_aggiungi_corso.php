<?php require_once 'header.php';
if (!isAdmin()) redirect('login.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descrizione = trim($_POST['descrizione'] ?? '');
    $orario = $_POST['orario'] ?? '';
    $posti = intval($_POST['posti_max'] ?? 0);

    if (empty($nome) || empty($orario) || $posti <= 0) {
        $error = "Compila tutti i campi correttamente.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO corsi (nome, descrizione, orario, posti_max) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $descrizione, $orario, $posti]);
        $_SESSION['msg'] = "Corso aggiunto con successo.";
        redirect('admin.php');
    }
}
?>
<h1>Aggiungi Corso</h1>
<form method="post">
    <label>Nome: <input type="text" name="nome" required></label>
    <label>Descrizione: <textarea name="descrizione"></textarea></label>
    <label>Orario: <input type="datetime-local" name="orario" required></label>
    <label>Posti massimi: <input type="number" name="posti_max" min="1" required></label>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <button type="submit">Aggiungi</button>
</form>
<p><a href="admin.php">Torna indietro</a></p>
<?php require_once 'footer.php'; ?>