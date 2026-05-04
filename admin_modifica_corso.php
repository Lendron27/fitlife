<?php require_once 'header.php';
if (!isAdmin()) redirect('login.php');

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM corsi WHERE id = ?");
$stmt->execute([$id]);
$corso = $stmt->fetch();
if (!$corso) die("Corso non trovato.");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descrizione = trim($_POST['descrizione'] ?? '');
    $orario = $_POST['orario'] ?? '';
    $posti = intval($_POST['posti_max'] ?? 0);

    // Controllo posti già prenotati
    $occ = $pdo->prepare("SELECT COUNT(*) FROM prenotazioni WHERE corso_id = ?");
    $occ->execute([$id]);
    $occupati = $occ->fetchColumn();
    if ($posti < $occupati) {
        $error = "I posti massimi non possono essere inferiori alle prenotazioni già effettuate ($occupati).";
    } elseif (empty($nome) || empty($orario) || $posti <= 0) {
        $error = "Compila tutti i campi correttamente.";
    } else {
        $upd = $pdo->prepare("UPDATE corsi SET nome=?, descrizione=?, orario=?, posti_max=? WHERE id=?");
        $upd->execute([$nome, $descrizione, $orario, $posti, $id]);
        $_SESSION['msg'] = "Corso aggiornato.";
        redirect('admin.php');
    }
}

$orario_val = date('Y-m-d\TH:i', strtotime($corso['orario']));
?>
<h1>Modifica Corso</h1>
<form method="post">
    <label>Nome: <input type="text" name="nome" value="<?php echo escape($corso['nome']); ?>" required></label>
    <label>Descrizione: <textarea name="descrizione"><?php echo escape($corso['descrizione']); ?></textarea></label>
    <label>Orario: <input type="datetime-local" name="orario" value="<?php echo $orario_val; ?>" required></label>
    <label>Posti massimi: <input type="number" name="posti_max" min="1" value="<?php echo $corso['posti_max']; ?>" required></label>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <button type="submit">Salva modifiche</button>
</form>
<p><a href="admin.php">Annulla</a></p>
<?php require_once 'footer.php'; ?>