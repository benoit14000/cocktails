<?php


// index.php - Mini générateur de cocktails (PHP), Fais un fichier index.php et place-le dans un dossier d’un serveur local (XAMPP / Laragon). Ouvre http://localhost/....


$cocktails = [
    [
        "name" => "Mojito",
        "ingredients" => ["rhum","citron vert","menthe","sucre","eau gazeuse"],
        "description" => "Cocktail cubain frais à la menthe et citron vert."
    ],
    [
        "name" => "Margarita",
        "ingredients" => ["tequila","triple sec","citron vert","sel"],
        "description" => "Cocktail acidulé à base de tequila."
    ],
    [
        "name" => "Negroni",
        "ingredients" => ["gin","campari","vermouth rouge"],
        "description" => "Amer et aromatique — apéritif raffiné."
    ],
    [
        "name" => "Piña Colada",
        "ingredients" => ["rhum","lait de coco","ananas"],
        "description" => "Douce et tropicale."
    ],
];

function normalize($s) {
    return mb_strtolower(trim($s));
}

$matches = [];
$pantry = [];
$allow_missing = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['ingredients'] ?? '';
    $allow_missing = isset($_POST['allow']) ? intval($_POST['allow']) : 0;
    $parts = array_filter(array_map('normalize', explode(',', $input)));
    $pantry = array_flip($parts); // lookup rapide

    foreach ($cocktails as $c) {
        $needed = array_map('normalize', $c['ingredients']);
        $missing = array_diff($needed, array_keys($pantry));
        if (count($missing) <= $allow_missing) {
            $matches[] = ['cocktail'=>$c, 'missing'=>$missing];
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Générateur de cocktails</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;margin:40px;}
.card{border:1px solid #ddd;padding:12px;margin:8px 0;border-radius:6px;}
</style>
</head>
<body>
<h1>Générateur de cocktails</h1>
<form method="post">
  <label>Entrez vos ingrédients (séparés par des virgules) :</label><br>
  <input type="text" name="ingredients" style="width:60%;" value="<?php echo isset($_POST['ingredients'])?htmlspecialchars($_POST['ingredients']):''; ?>"><br><br>
  <label>Nombre max d'ingrédients manquants :</label>
  <input type="number" name="allow" min="0" value="<?php echo intval($allow_missing); ?>">
  <button type="submit">Chercher</button>
</form>

<?php if ($_SERVER['REQUEST_METHOD']==='POST'): ?>
  <h2>Résultats</h2>
  <?php if (empty($matches)): ?>
    <p>Aucun cocktail trouvé avec ces critères.</p>
  <?php else: ?>
    <?php foreach ($matches as $m): $c=$m['cocktail']; ?>
      <div class="card">
        <strong><?php echo htmlspecialchars($c['name']); ?></strong><br>
        Ingrédients : <?php echo htmlspecialchars(implode(', ', $c['ingredients'])); ?><br>
        <?php if (!empty($m['missing'])): ?>
          <em>Ingrédients manquants : <?php echo htmlspecialchars(implode(', ', $m['missing'])); ?></em><br>
        <?php else: ?>
          <em>Tous les ingrédients disponibles ✅</em><br>
        <?php endif; ?>
        <p><?php echo htmlspecialchars($c['description']); ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
<?php endif; ?>

</body>
</html>
