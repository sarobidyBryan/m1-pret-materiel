<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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
    <h2>Équipements</h2>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$equipements): ?>
          <tr><td colspan="4">Aucun équipement</td></tr>
        <?php else: ?>
          <?php foreach ($equipements as $eq): ?>
            <?php
            $couleur = match ($eq['etat']) {
                'Disponible' => 'success',
                'Prêté' => 'warning',
                'En panne' => 'danger',
                default => 'secondary',
            };
            ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge text-bg-<?= e($couleur) ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-outline-primary btn-sm" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
  </main>

  <footer class="border-top text-center text-body-secondary py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
