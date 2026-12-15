<?php
require 'config.php';

$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    // Concaténation directe : c'est LA faille
    // id est numérique : pas de guillemets, donc pas besoin de fermer une chaîne
    $sql = "DELETE FROM messages WHERE id=$id";
    $r = ['requete' => $sql];

    try {
        $nb = db()->exec($sql);
        $r['message'] = "$nb message(s) supprimé(s).";
    } catch (PDOException $ex) {
        $r['message'] = "Erreur SQL : " . $ex->getMessage();
    }
}

// Liste des messages pour vérifier le résultat
$messages = db()->query("SELECT id, auteur, contenu FROM messages ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Scénario 5 | TP Injection SQL</title>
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
<h1>Scénario 5 : Supprimer plus que prévu</h1>
<p><strong>Objectif :</strong> supprimer <strong>tous</strong> les messages en une seule fois, alors que ce formulaire n'en supprime qu'un par identifiant.</p>

<form method="post">
    <label>Identifiant du message <input type="text" name="id"></label>
    <button type="submit">Supprimer</button>
</form>

<?php if ($r): ?>
    <pre class="requete"><?= htmlspecialchars($r['requete']) ?></pre>
    <p class="message"><?= htmlspecialchars($r['message']) ?></p>
<?php endif; ?>

<h2>Messages</h2>
<table>
    <thead><tr><th>id</th><th>auteur</th><th>contenu</th></tr></thead>
    <tbody>
    <?php foreach ($messages as $row): ?>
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
