<?php
require 'config.php';

$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $e = $_POST['email'] ?? '';
    $p = $_POST['password'] ?? '';

    // Concaténation directe : c'est LA faille
    // Seul le rôle est fixé par le serveur
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$u', '$e', '$p', 'user')";
    $r = ['requete' => $sql];

    try {
        db()->exec($sql);
        $r['message'] = "Inscription réussie.";
    } catch (PDOException $ex) {
        $r['message'] = "Erreur SQL : " . $ex->getMessage();
    }
}

// Liste des comptes pour vérifier le résultat
$users = db()->query("SELECT id, username, email, role FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Scénario 3 | TP Injection SQL</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 2rem auto; }
        .requete { background: #f4f4f4; padding: .5rem; white-space: pre-wrap; }
        .message { font-weight: bold; }
        label { display: block; margin: .4rem 0; }
        table { border-collapse: collapse; margin-top: .5rem; }
        th, td { border: 1px solid #ccc; padding: .3rem .7rem; text-align: left; }
    </style>
</head>
<body>
<p><a href="index.php">← Retour au sommaire</a></p>
<h1>Scénario 3 : S'octroyer des droits</h1>
<p><strong>Objectif :</strong> créer un compte dont le rôle est <code>admin</code>, alors que le formulaire d'inscription attribue toujours le rôle <code>user</code>.</p>

<form method="post">
    <label>Identifiant <input type="text" name="username"></label>
    <label>Email <input type="text" name="email"></label>
    <label>Mot de passe <input type="text" name="password"></label>
    <button type="submit">S'inscrire</button>
</form>

<?php if ($r): ?>
    <pre class="requete"><?= htmlspecialchars($r['requete']) ?></pre>
    <p class="message"><?= htmlspecialchars($r['message']) ?></p>
<?php endif; ?>

<h2>Comptes existants</h2>
<table>
    <thead><tr><th>id</th><th>username</th><th>email</th><th>role</th></tr></thead>
    <tbody>
    <?php foreach ($users as $row): ?>
        <tr>
            <?php foreach ($row as $val): ?>
                <td><?= htmlspecialchars((string)$val) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>