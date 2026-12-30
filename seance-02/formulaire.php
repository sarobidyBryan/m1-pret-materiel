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
            <a class="nav-link" href="liste.html">Équipements</a>
            <a class="nav-link active" href="formulaire.html" aria-current="page">Nouveau prêt</a>
          </div>
          <button id="theme-bouton" class="btn btn-outline-secondary ms-md-auto" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>
  <main class="container my-4">
  <h2 class="mb-4">Nouveau prêt</h2>
<form action="#" method="post">

  <div class="mb-3">
  <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
  <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
  </div>

  <div class="mb-3">
  <label class="form-label" for="email">E-mail</label>
  <input class="form-control" type="email" id="email" name="email" required>
  </div>

  <div class="mb-3">
  <label class="form-label" for="equipement">Équipement</label>
  <select class="form-select" id="equipement" name="equipement">
    <option value="VP-001">Vidéoprojecteur</option>
    <option value="VP-002">Moniteur</option>
    <option value="VP-003">Imprimante</option>
    <option value="VP-004">Onduleur</option>
  </select>
  </div>

  <div class="row">
  <div class="col-md-6 mb-3">
  <label class="form-label" for="date_sortie">Date de sortie</label>
  <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
  </div>

  <div class="col-md-6 mb-3">
  <label class="form-label" for="date_retour">Retour prévu</label>
  <input class="form-control" type="date" id="date_retour" name="date_retour" required>
  </div>
  </div>

  <div class="mb-3">
  <label class="form-label" for="remarques">Remarques</label>
  <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
  </div>

  <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
</form>

  </main>

  <footer class="border-top text-center text-body-secondary py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
