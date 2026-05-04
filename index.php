<?php require_once 'header.php'; ?>
<h1>Benvenuto su FitLife</h1>
<p>La tua palestra a portata di click. Scopri i nostri corsi e prenota il tuo posto.</p>

<h2>Corsi in evidenza</h2>
<?php
$stmt = $pdo->query("SELECT * FROM corsi ORDER BY orario ASC LIMIT 3");
while ($corso = $stmt->fetch()):
    $disponibili = postiDisponibili($pdo, $corso['id']);
?>
    <div class="corso-card">
        <h3><?php echo escape($corso['nome']); ?></h3>
        <p><?php echo escape($corso['descrizione']); ?></p>
        <p><strong>Orario:</strong> <?php echo date('d/m/Y H:i', strtotime($corso['orario'])); ?></p>
        <p>Posti disponibili: <?php echo $disponibili; ?>/<?php echo $corso['posti_max']; ?></p>
    </div>
<?php endwhile; ?>
<?php require_once 'footer.php'; ?>