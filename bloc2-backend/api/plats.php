<?php
require_once __DIR__ . '/../classes/Cnx.php';
require_once __DIR__ . '/../classes/Plat.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$f = $_GET['famille'] ?? null;
echo json_encode($f ? Plat::parFamille($f) : Plat::toutes(), JSON_UNESCAPED_UNICODE);
