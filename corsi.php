<?php require_once 'header.php'; ?>
<h1>Catalogo Corsi</h1>
<?php
$stmt = $pdo->query("SELECT * FROM corsi ORDER BY orario ASC");
while ($corso = $stmt->fetch()):
    $disponibili = postiDisponibili($pdo, $corso['id']);
    $prenotato = false;
    if (isLoggedIn()) {
        $check = $pdo->prepare("SELECT id FROM prenotazioni WHERE utente_id = ? AND corso_id = ?");
        $check->execute([$_SESSION['utente_id'], $corso['id']]);
        $prenotato = $check->fetch() ? true : false;
    }
?>
    <div class="corso-card">
        <h3><?php echo escape($corso['nome']); ?></h3>
        <p><?php echo escape($corso['descrizione']); ?></p>
        <p><strong>Orario:</strong> <?php echo date('d/m/Y H:i', strtotime($corso['orario'])); ?></p>
        <p>Posti disponibili: <?php echo $disponibili; ?>/<?php echo $corso['posti_max']; ?></p>
        <?php if (isLoggedIn()): ?>
            <?php if ($prenotato): ?>
                <button disabled>Già prenotato</button>
            <?php elseif ($disponibili > 0): ?>
                <a href="prenota.php?corso_id=<?php echo $corso['id']; ?>" class="btn">Prenota</a>
            <?php else: ?>
                <button disabled>Completo</button>
            <?php endif; ?>
        <?php else: ?>
            <em>Accedi per prenotare</em>
        <?php endif; ?>
    </div>
<?php endwhile; ?>
<?php require_once 'footer.php'; ?>