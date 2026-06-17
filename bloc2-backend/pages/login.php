<?php
session_start();
require_once __DIR__ . '/../classes/Cnx.php';
require_once __DIR__ . '/../classes/MembreEquipage.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $m = MembreEquipage::authentifier(trim($_POST['login'] ?? ''), $_POST['secret'] ?? '');
    if ($m !== null) {
        $_SESSION['mid']   = $m['id'];
        $_SESSION['poste'] = $m['poste'];
        header('Location: accueil-staff.php'); exit;
    }
    $err = "Identifiants invalides.";
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Wakdo Combos · staff</title>
<link rel="stylesheet" href="../assets/back.css"></head>
<body class="page-staff">
<main class="bloc-staff">
<h1>Wakdo Combos</h1>
<p class="info">Espace équipage</p>
<?php if ($err): ?><p class="alerte"><?= htmlspecialchars($err) ?></p><?php endif; ?>
<form method="POST">
<p><label>Login<br><input type="text" name="login" required></label></p>
<p><label>Mot de passe<br><input type="password" name="secret" required></label></p>
<button>Embarquer</button>
</form>
<p class="hint">Démo (mdp <code>wakdo123</code>) : admin, preparation, accueil</p>
</main></body></html>
