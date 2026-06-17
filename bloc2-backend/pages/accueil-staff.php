<?php
session_start();
if (empty($_SESSION['mid'])) { header('Location: login.php'); exit; }
$poste = $_SESSION['poste'];
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Wakdo Combos · staff</title>
<link rel="stylesheet" href="../assets/back.css"></head><body>
<header class="entete-staff">
    <h1>Wakdo Combos · espace équipage</h1>
    <p>Poste : <strong><?= htmlspecialchars($poste) ?></strong> — <a href="quitter.php">débarquer</a></p>
</header>
<main>
<h2>Bienvenue</h2>
<ul class="liens-staff">
<?php if ($poste === 'admin'): ?>
    <li><a href="plats.php">Gestion des plats</a></li>
    <li><a href="combos.php">Composition des combos</a></li>
    <li><a href="equipage.php">Gestion de l'équipage</a></li>
<?php endif; ?>
<?php if (in_array($poste, ['admin','preparation'], true)): ?>
    <li><a href="preparation.php">Préparation des bons</a></li>
<?php endif; ?>
<?php if (in_array($poste, ['admin','accueil'], true)): ?>
    <li><a href="remise.php">Remise au comptoir</a></li>
<?php endif; ?>
</ul>
</main></body></html>
