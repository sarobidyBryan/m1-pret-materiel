<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
$prets = [];

if ($id !== false && $id !== null) {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
}

if (!$equipement) {
    http_response_code(404);
} else {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Detail du materiel | Pret de materiel</title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <div class="navbar-nav">
            <a class="nav-link" href="index.php">Accueil</a>
            <a class="nav-link active" href="liste.php" aria-current="page">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
          <button id="theme-bouton" class="btn btn-outline-secondary ms-md-auto" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>
  <main class="container my-4">
    <a href="liste.php" class="btn btn-link ps-0 mb-3">&larr; Retour a la liste</a>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger">Equipement introuvable.</div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <h1 class="h4 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
          <p class="card-text">Etat : <?= e($equipement['etat']) ?></p>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h4">Historique des prets</h2>
      <?php if (!$prets): ?>
        <p>Aucun pret pour cet equipement.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · Sortie : <?= e($pret['date_sortie']) ?> · Retour prevu : <?= e($pret['date_retour_prevue']) ?>
              <?php if ($pret['date_retour_effective']): ?>
                · Retour effectif : <?= e($pret['date_retour_effective']) ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer class="border-top text-center text-body-secondary py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
