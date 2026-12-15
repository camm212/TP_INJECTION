<?php
require 'config.php';

$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $_POST['recherche'] ?? '';

    // Concaténation directe : c'est LA faille
    $sql = "SELECT nom, prix FROM produits WHERE nom ILIKE '%$q%'";
    $r = ['requete' => $sql, 'lignes' => []];

    try {
        $r['lignes'] = db()->query($sql)->fetchAll();
        $r['message'] = count($r['lignes']) . " résultat(s).";
    } catch (PDOException $e) {
        $r['message'] = "Erreur SQL : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Scénario 2 | TP Injection SQL</title>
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
<h1>Scénario 2 : Extraire des données cachées</h1>
<p><strong>Objectif :</strong> afficher les identifiants et mots de passe de la table <code>users</code> depuis ce formulaire de recherche de produits.</p>

<form method="post">
    <label>Nom du produit <input type="text" name="recherche"></label>
    <button type="submit">Rechercher</button>
</form>

<?php if ($r): ?>
    <pre class="requete"><?= htmlspecialchars($r['requete']) ?></pre>
    <p class="message"><?= htmlspecialchars($r['message']) ?></p>

    <?php if (!empty($r['lignes'])): ?>
        <table>
            <thead>
            <tr>
                <?php foreach (array_keys($r['lignes'][0]) as $col): ?>
                    <th><?= htmlspecialchars($col) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($r['lignes'] as $ligne): ?>
                <tr>
                    <?php foreach ($ligne as $val): ?>
                        <td><?= htmlspecialchars((string)$val) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>
</body>
</html>