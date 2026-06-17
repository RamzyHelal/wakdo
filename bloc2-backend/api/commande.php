<?php
require_once __DIR__ . '/../classes/Cnx.php';
require_once __DIR__ . '/../classes/Bon.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'methode non autorisee']); exit;
}

$d = json_decode(file_get_contents('php://input'), true);
if (!is_array($d) || empty($d['numero_client']) || empty($d['articles'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'payload invalide']); exit;
}

try {
    Cnx::get()->beginTransaction();
    $b = new Bon();
    $b->numClient = (int)$d['numero_client'];
    $b->mode      = $d['type'] === 'emporter' ? 'emporter' : 'sur_place';
    $b->montant   = (float)($d['total'] ?? 0);
    $id = $b->enr();
    foreach ($d['articles'] as $art) {
        Bon::poserLigne(
            $id,
            (string)($art['nom'] ?? ''),
            (float)($art['prix_unitaire'] ?? 0),
            (int)($art['quantite'] ?? 1)
        );
    }
    Cnx::get()->commit();
    echo json_encode(['succes' => true, 'bon' => $id]);
} catch (Throwable $e) {
    Cnx::get()->rollBack();
    http_response_code(500);
    echo json_encode(['erreur' => 'erreur serveur']);
}
