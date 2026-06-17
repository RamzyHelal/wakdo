<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';

// reserve a l'admin
if (empty($_SESSION['mid']) || $_SESSION['poste'] !== 'admin') {
    header('Location: login.php'); exit;
}

$db = Cnx::get();

// le combo est compose de plats existants (burger / accomp / boisson / sauce)
$combos = $db->query("
    SELECT c.id, c.nom, c.prix,
           pb.intitule AS burger,
           pa.intitule AS accomp,
           pd.intitule AS boisson,
           ps.intitule AS sauce
    FROM combo c
    JOIN plat pb ON pb.id = c.burger_id
    JOIN plat pa ON pa.id = c.accomp_id
    JOIN plat pd ON pd.id = c.boisson_id
    LEFT JOIN plat ps ON ps.id = c.sauce_id
    ORDER BY c.nom
")->fetchAll();
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Combos · Wakdo Combos</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff"><h1>Composition des combos</h1><p><a href="accueil-staff.php">← retour</a></p></header>
<main>
<p class="info-bonne"><?= count($combos) ?> combo<?= count($combos) > 1 ? 's' : '' ?> en carte</p>
<table class="tbl-combos">
<thead><tr><th>#</th><th>Nom</th><th>Burger</th><th>Accomp.</th><th>Boisson</th><th>Sauce</th><th>Prix</th></tr></thead>
<tbody>
<?php foreach ($combos as $c): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= htmlspecialchars($c['nom']) ?></td>
    <td><?= htmlspecialchars($c['burger']) ?></td>
    <td><?= htmlspecialchars($c['accomp']) ?></td>
    <td><?= htmlspecialchars($c['boisson']) ?></td>
    <td><?= htmlspecialchars($c['sauce'] ?? '—') ?></td>
    <td><?= number_format((float)$c['prix'], 2, ',', ' ') ?> €</td>
</tr>
<?php endforeach; ?>
<?php if (empty($combos)): ?>
<tr><td colspan="7" style="text-align:center;color:#888;padding:20px">Aucun combo defini pour le moment.</td></tr>
<?php endif; ?>
</tbody></table>
</main></body></html>
