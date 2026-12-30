<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> | Prêt de matériel</title>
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
            <a class="nav-link<?= $pageActive === 'accueil' ? ' active' : '' ?>" href="index.php"<?= $pageActive === 'accueil' ? ' aria-current="page"' : '' ?>>Accueil</a>
            <a class="nav-link<?= $pageActive === 'liste' ? ' active' : '' ?>" href="liste.php"<?= $pageActive === 'liste' ? ' aria-current="page"' : '' ?>>Équipements</a>
            <a class="nav-link<?= $pageActive === 'formulaire' ? ' active' : '' ?>" href="formulaire.php"<?= $pageActive === 'formulaire' ? ' aria-current="page"' : '' ?>>Nouveau prêt</a>
          </div>
          <button id="theme-bouton" class="btn btn-outline-secondary ms-md-auto" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>
