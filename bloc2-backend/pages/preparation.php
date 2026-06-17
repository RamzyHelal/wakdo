<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';
require_once __DIR__ . '/../classes/Bon.php';

if (empty($_SESSION['mid']) || !in_array($_SESSION['poste'], ['admin','preparation'], true)) {
    header('Location: login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = Bon::chercher((int)($_POST['bon'] ?? 0));
    if ($row && in_array($_POST['vers'] ?? '', ['en_cours','prete'], true)) {
        $b = new Bon(); $b->id = $row['id'];
        $b->changerEtat($_POST['vers']);
    }
    header('Location: preparation.php'); exit;
}

$bons = Bon::aFairePourLaCuisine();
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Préparation · Wakdo Combos</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff"><h1>Préparation des bons</h1><p><a href="accueil-staff.php">← retour</a></p></header>
<main>
<p class="info-bonne"><?= count($bons) ?> bon<?= count($bons) > 1 ? 's' : '' ?> en attente</p>
<table class="tbl-prep">
<thead><tr><th>#</th><th>N° client</th><th>État</th><th>Heure</th><th></th></tr></thead>
<tbody>
<?php foreach ($bons as $b): ?>
<tr><td><?= $b['id'] ?></td><td><?= $b['num_client'] ?></td><td><?= $b['etat'] ?></td>
<td><?= date('H:i', strtotime($b['horodatage'])) ?></td>
<td><form method="POST"><input type="hidden" name="bon" value="<?= $b['id'] ?>">
<?php if ($b['etat'] === 'nouveau'): ?><button name="vers" value="en_cours">Commencer</button>
<?php else: ?><button name="vers" value="prete">Marquer prêt</button><?php endif; ?>
</form></td></tr>
<?php endforeach; ?>
</tbody></table></main></body></html>
