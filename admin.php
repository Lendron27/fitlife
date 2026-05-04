<?php require_once 'header.php';
if (!isAdmin()) redirect('login.php');
?>
<h1>Amministrazione Corsi</h1>
<?php if (isset($_SESSION['msg'])): ?>
    <div class="msg"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
<?php endif; ?>
<a href="admin_aggiungi_corso.php" class="btn">Aggiungi Corso</a>
<table>
<tr><th>Nome</th><th>Descrizione</th><th>Orario</th><th>Posti Max</th><th>Azioni</th></tr>
<?php
$corsi = $pdo->query("SELECT * FROM corsi ORDER BY orario ASC");
while ($c = $corsi->fetch()):
?>
<tr>
    <td><?php echo escape($c['nome']); ?></td>
    <td><?php echo escape($c['descrizione']); ?></td>
    <td><?php echo date('d/m/Y H:i', strtotime($c['orario'])); ?></td>
    <td><?php echo $c['posti_max']; ?></td>
    <td>
        <a href="admin_modifica_corso.php?id=<?php echo $c['id']; ?>">Modifica</a>
        <a href="admin_elimina_corso.php?id=<?php echo $c['id']; ?>" onclick="return confirm('Eliminare questo corso?');">Elimina</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<?php require_once 'footer.php'; ?>