<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';

// reserve a l'admin
if (empty($_SESSION['mid']) || $_SESSION['poste'] !== 'admin') {
    header('Location: login.php'); exit;
}

$db = Cnx::get();

// changement de poste d'un membre
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['membre'] ?? 0);
    $vers = $_POST['vers'] ?? '';
    if ($id > 0 && in_array($vers, ['admin','preparation','accueil'], true)) {
        $db->prepare('UPDATE membre_equipage SET poste = ? WHERE id = ?')->execute([$vers, $id]);
    }
    header('Location: equipage.php'); exit;
}

$membres = $db->query('SELECT id, nom_login, poste, cree_le FROM membre_equipage ORDER BY nom_login')->fetchAll();
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Equipage · Wakdo Combos</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff"><h1>Gestion de l equipage</h1><p><a href="accueil-staff.php">← retour</a></p></header>
<main>
<p class="info-bonne"><?= count($membres) ?> membre<?= count($membres) > 1 ? 's' : '' ?> dans l equipe</p>
<table class="tbl-equipage">
<thead><tr><th>#</th><th>Login</th><th>Poste actuel</th><th>Changer poste</th></tr></thead>
<tbody>
<?php foreach ($membres as $m): ?>
<tr>
    <td><?= $m['id'] ?></td>
    <td><?= htmlspecialchars($m['nom_login']) ?></td>
    <td><?= htmlspecialchars($m['poste']) ?></td>
    <td>
        <form method="POST" style="display:inline-flex;gap:6px">
            <input type="hidden" name="membre" value="<?= $m['id'] ?>">
            <select name="vers">
                <option value="admin"<?= $m['poste'] === 'admin' ? ' selected' : '' ?>>admin</option>
                <option value="preparation"<?= $m['poste'] === 'preparation' ? ' selected' : '' ?>>preparation</option>
                <option value="accueil"<?= $m['poste'] === 'accueil' ? ' selected' : '' ?>>accueil</option>
            </select>
            <button class="action" type="submit">Appliquer</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table>
</main></body></html>
