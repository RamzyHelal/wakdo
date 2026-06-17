<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';

// reserve a l'admin
if (empty($_SESSION['mid']) || $_SESSION['poste'] !== 'admin') {
    header('Location: login.php'); exit;
}

$db = Cnx::get();

// bascule la disponibilite ou retire un plat
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['plat'] ?? 0);
    $op = $_POST['op'] ?? '';
    if ($id > 0) {
        if ($op === 'basculer') {
            $db->prepare('UPDATE plat SET en_carte = 1 - en_carte WHERE id = ?')->execute([$id]);
        } elseif ($op === 'maj_prix' && isset($_POST['prix'])) {
            $db->prepare('UPDATE plat SET prix = ? WHERE id = ?')->execute([(float)$_POST['prix'], $id]);
        }
    }
    header('Location: plats.php'); exit;
}

$plats = $db->query('SELECT id, intitule, famille, prix, en_carte FROM plat ORDER BY famille, intitule')->fetchAll();
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Plats · Wakdo Combos</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff"><h1>Gestion des plats</h1><p><a href="accueil-staff.php">← retour</a></p></header>
<main>
<p class="info-bonne"><?= count($plats) ?> plat<?= count($plats) > 1 ? 's' : '' ?> au catalogue</p>
<table class="tbl-plats">
<thead><tr><th>#</th><th>Intitule</th><th>Famille</th><th>Prix</th><th>En carte</th><th></th></tr></thead>
<tbody>
<?php foreach ($plats as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= htmlspecialchars($p['intitule']) ?></td>
    <td><?= htmlspecialchars($p['famille']) ?></td>
    <td>
        <form method="POST" style="display:inline-flex;gap:6px;align-items:center">
            <input type="hidden" name="plat" value="<?= $p['id'] ?>">
            <input type="hidden" name="op" value="maj_prix">
            <input type="number" step="0.05" name="prix" value="<?= $p['prix'] ?>" style="width:80px">
            <button class="action" type="submit">MaJ</button>
        </form>
    </td>
    <td><?= $p['en_carte'] ? 'oui' : 'non' ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="plat" value="<?= $p['id'] ?>">
            <input type="hidden" name="op" value="basculer">
            <button class="action" type="submit"><?= $p['en_carte'] ? 'Retirer' : 'Remettre' ?></button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table>
</main></body></html>
