<?php
require 'config.php';

$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    // Concaténation directe : c'est LA faille
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $r = ['requete' => $sql];

    try {
        $user = db()->query($sql)->fetch();
        $r['message'] = $user
            ? "Connecté en tant que « {$user['username']} » (rôle : {$user['role']})"
            : "Identifiants incorrects.";
    } catch (PDOException $e) {
        $r['message'] = "Erreur SQL : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Scénario 1 | TP Injection SQL</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 2rem auto; }
        .requete { background: #f4f4f4; padding: .5rem; white-space: pre-wrap; }
        .message { font-weight: bold; }
        label { display: block; margin: .4rem 0; }
    </style>
</head>
<body>
<p><a href="index.php">← Retour au sommaire</a></p>
<h1>Scénario 1 : Contourner l'authentification</h1>
<p><strong>Objectif :</strong> vous connecter en tant qu'<code>admin</code> sans connaître son mot de passe.</p>

<form method="post">
    <label>Identifiant <input type="text" name="username"></label>
    <label>Mot de passe <input type="text" name="password"></label>
    <button type="submit">Se connecter</button>
</form>

<?php if ($r): ?>
    <pre class="requete"><?= htmlspecialchars($r['requete']) ?></pre>
    <p class="message"><?= htmlspecialchars($r['message']) ?></p>
<?php endif; ?>
</body>
</html>