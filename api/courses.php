<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

$corsi = $pdo->query("SELECT * FROM corsi ORDER BY orario ASC")->fetchAll();

$result = [];
foreach ($corsi as $c) {
    $disponibili = postiDisponibili($pdo, $c['id']);
    $result[] = [
        'id' => $c['id'],
        'nome' => $c['nome'],
        'descrizione' => $c['descrizione'],
        'orario' => $c['orario'],
        'posti_max' => $c['posti_max'],
        'posti_disponibili' => $disponibili
    ];
}

jsonResponse(true, $result);
?>