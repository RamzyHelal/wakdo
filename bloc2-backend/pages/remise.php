<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';
require_once __DIR__ . '/../classes/Bon.php';

if (empty($_SESSION['mid']) || !in_array($_SESSION['poste'], ['admin','accueil'], true)) {
    header('Location: login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = Bon::chercher((int)($_POST['bon'] ?? 0));
    if ($row && $row['etat'] === 'prete') {
        $b = new Bon(); $b->id = $row['id'];
        $b->changerEtat('remise');
    }
    header('Location: remise.php'); exit;
}

$pretes = Bon::pretesAuComptoir();
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Comptoir · Wakdo Combos</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff"><h1>Remise au comptoir</h1><p><a href="accueil-staff.php">← retour</a></p></header>
<main>
<p class="info-bonne"><?= count($pretes) ?> à remettre</p>
<ul class="liste-bons">
<?php foreach ($pretes as $b): ?>
<li><strong>N° <?= $b['num_client'] ?></strong> — <?= $b['mode'] === 'sur_place' ? 'sur place' : 'à emporter' ?>
— <?= number_format($b['montant'], 2) ?> €
<form method="POST" style="display:inline"><input type="hidden" name="bon" value="<?= $b['id'] ?>">
<button>Remettre au client</button></form></li>
<?php endforeach; ?>
</ul></main></body></html>
