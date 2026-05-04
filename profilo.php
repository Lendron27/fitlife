<?php require_once 'header.php'; ?>
<h1>Il mio profilo</h1>
<?php if (isset($_SESSION['msg'])): ?>
    <div class="msg"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
<?php endif; ?>

<p>Nome: <?php echo escape($_SESSION['nome']); ?></p>
<p>Cognome: <?php echo escape($_SESSION['cognome']); ?></p>
<p>Email: <?php echo escape($_SESSION['email']); ?></p>
<a href="cambia_password.php">Cambia password</a>

<h2>Le mie prenotazioni</h2>
<?php
$stmt = $pdo->prepare("
    SELECT p.id AS pren_id, c.nome, c.orario, c.descrizione 
    FROM prenotazioni p
    JOIN corsi c ON p.corso_id = c.id
    WHERE p.utente_id = ?
    ORDER BY c.orario
");
$stmt->execute([$_SESSION['utente_id']]);
$prenotazioni = $stmt->fetchAll();
if ($prenotazioni):
    foreach ($prenotazioni as $p):
?>
    <div class="prenotazione">
        <strong><?php echo escape($p['nome']); ?></strong> -
        <?php echo date('d/m/Y H:i', strtotime($p['orario'])); ?>
        <a href="annulla_prenotazione.php?id=<?php echo $p['pren_id']; ?>">Annulla</a>
    </div>
<?php
    endforeach;
else:
    echo "<p>Nessuna prenotazione attiva.</p>";
endif;
?>
<?php require_once 'footer.php'; ?>