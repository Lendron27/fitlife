<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $corsi = $pdo->query("SELECT * FROM corsi ORDER BY orario ASC")->fetchAll();
        jsonResponse(true, $corsi);
        break;

    case 'POST':
        $input = getJsonInput();
        $nome = trim($input['nome'] ?? '');
        $descrizione = trim($input['descrizione'] ?? '');
        $orario = $input['orario'] ?? '';
        $posti_max = intval($input['posti_max'] ?? 0);
        if (empty($nome) || empty($orario) || $posti_max <= 0) {
            jsonResponse(false, null, 'Campi obbligatori mancanti o non validi', 422);
        }
        $stmt = $pdo->prepare("INSERT INTO corsi (nome, descrizione, orario, posti_max) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $descrizione, $orario, $posti_max]);
        jsonResponse(true, ['id' => $pdo->lastInsertId()], 'Corso aggiunto', 201);
        break;

    case 'PUT':
        $input = getJsonInput();
        $id = intval($input['id'] ?? 0);
        $nome = trim($input['nome'] ?? '');
        $descrizione = trim($input['descrizione'] ?? '');
        $orario = $input['orario'] ?? '';
        $posti_max = intval($input['posti_max'] ?? 0);
        if ($id <= 0) jsonResponse(false, null, 'ID corso mancante', 422);

        // Controlla prenotazioni esistenti
        $occ = $pdo->prepare("SELECT COUNT(*) FROM prenotazioni WHERE corso_id = ?");
        $occ->execute([$id]);
        $occupati = $occ->fetchColumn();
        if ($posti_max < $occupati) {
            jsonResponse(false, null, "Posti massimi ($posti_max) inferiori alle prenotazioni ($occupati)", 422);
        }
        $stmt = $pdo->prepare("UPDATE corsi SET nome=?, descrizione=?, orario=?, posti_max=? WHERE id=?");
        $stmt->execute([$nome, $descrizione, $orario, $posti_max, $id]);
        jsonResponse(true, null, 'Corso aggiornato');
        break;

    case 'DELETE':
        $input = getJsonInput();
        $id = intval($input['id'] ?? 0);
        if ($id <= 0) jsonResponse(false, null, 'ID corso mancante', 422);

        $occ = $pdo->prepare("SELECT COUNT(*) FROM prenotazioni WHERE corso_id = ?");
        $occ->execute([$id]);
        if ($occ->fetchColumn() > 0) {
            jsonResponse(false, null, 'Impossibile eliminare: ci sono prenotazioni attive', 409);
        }
        $pdo->prepare("DELETE FROM corsi WHERE id = ?")->execute([$id]);
        jsonResponse(true, null, 'Corso eliminato');
        break;

    default:
        jsonResponse(false, null, 'Metodo non consentito', 405);
}
?>