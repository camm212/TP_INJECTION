<?php
require 'config.php';

$id_connecte = 2; // alice, fixé en dur pour le TP

$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $e = $_POST['email'] ?? '';

    // Concaténation directe : c'est LA faille
    $sql = "UPDATE users SET email='$e' WHERE id=$id_connecte";
    $r = ['requete' => $sql];

    try {
        $nb = db()->exec($sql);
        $r['message'] = "Profil mis à jour ($nb ligne(s) modifiée(s)).";
    } catch (PDOException $ex) {
        $r['message'] = "Erreur SQL : " . $ex->getMessage();
    }
}

// Liste des comptes pour vérifier le résultat (mots de passe visibles pour le TP)
$users = db()->query("SELECT id, username, email, password, role FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Scénario 4 | TP Injection SQL</title>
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
<h1>Scénario 4 : Modifier ce qui ne nous appartient pas</h1>
<p>Vous êtes connecté en tant que <strong>alice</strong> (id <?= $id_connecte ?>).</p>
<p><strong>Objectif :</strong> changer le mot de passe du compte <code>admin</code>, alors que ce formulaire ne permet de modifier que votre propre email.</p>

<form method="post">
    <label>Nouvel email <input type="text" name="email"></label>
    <button type="submit">Mettre à jour</button>
</form>

<?php if ($r): ?>
    <pre class="requete"><?= htmlspecialchars($r['requete']) ?></pre>
    <p class="message"><?= htmlspecialchars($r['message']) ?></p>
<?php endif; ?>

<h2>Comptes</h2>
<table>
    <thead><tr><th>id</th><th>username</th><th>email</th><th>password</th><th>role</th></tr></thead>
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