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
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <div class="navbar-nav">
            <a class="nav-link" href="index.html">Accueil</a>
            <a class="nav-link active" href="liste.html" aria-current="page">Équipements</a>
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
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
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>VP-002</td><td>Moniteur</td><td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>VP-003</td><td>Imprimante</td><td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>VP-004</td><td>Onduleur</td><td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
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
