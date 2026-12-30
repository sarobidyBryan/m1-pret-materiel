<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$emprunteur = '';
$email = '';
$dateSortie = '';
$dateRetour = '';
$remarques = '';
$equipement = (isset($_GET['equipement']) && is_scalar($_GET['equipement'])) ? (string) $_GET['equipement'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim(is_string($_POST['emprunteur'] ?? null) ? $_POST['emprunteur'] : '');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $dateSortie = is_string($_POST['date_sortie'] ?? null) ? $_POST['date_sortie'] : '';
    $dateRetour = is_string($_POST['date_retour'] ?? null) ? $_POST['date_retour'] : '';
    $remarques = trim(is_string($_POST['remarques'] ?? null) ? $_POST['remarques'] : '');
    $equipement = is_string($_POST['equipement'] ?? null) ? $_POST['equipement'] : '';

    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    $sortie = DateTime::createFromFormat('!Y-m-d', $dateSortie);
    $retour = DateTime::createFromFormat('!Y-m-d', $dateRetour);
    if (!$sortie || $sortie->format('Y-m-d') !== $dateSortie) {
        $erreurs[] = 'La date de sortie est obligatoire et doit etre valide.';
    }
    if (!$retour || $retour->format('Y-m-d') !== $dateRetour) {
        $erreurs[] = 'La date de retour est obligatoire et doit etre valide.';
    }
    if ($sortie && $retour && $sortie->format('Y-m-d') === $dateSortie && $retour->format('Y-m-d') === $dateRetour && $retour < $sortie) {
        $erreurs[] = 'Le retour ne peut pas etre avant la sortie.';
    }

    $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([ctype_digit($equipement) ? (int) $equipement : 0]);
    if (!$requete->fetch()) {
        $erreurs[] = "L'equipement choisi n'est pas disponible.";
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();
            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $requete->execute([(int) $equipement]);
            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "L'equipement choisi n'est plus disponible.";
            } else {
                $requete = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                $requete->execute([(int) $equipement, $emprunteur, $email, $dateSortie, $dateRetour, $remarques]);
                $pdo->commit();
                header('Location: detail.php?id=' . (int) $equipement);
                exit;
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Le pret n'a pas pu etre enregistre.";
        }
    }
}

$equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
$equipementDisponible = false;
foreach ($equipements as $eq) {
    if ($equipement === (string) $eq['id']) {
        $equipementDisponible = true;
    }
}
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
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link active" href="formulaire.php" aria-current="page">Nouveau prêt</a>
          </div>
          <button id="theme-bouton" class="btn btn-outline-secondary ms-md-auto" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>
  <main class="container my-4">
  <h2 class="mb-4">Nouveau prêt</h2>
<?php if ($erreurs): ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form action="formulaire.php" method="post">

  <div class="mb-3">
  <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
  <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
  </div>

  <div class="mb-3">
  <label class="form-label" for="email">E-mail</label>
  <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
  </div>

  <div class="mb-3">
  <label class="form-label" for="equipement">Équipement</label>
  <select class="form-select" id="equipement" name="equipement" required>
    <option value="">Choisir un equipement</option>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $equipement !== '' && !$equipementDisponible): ?>
      <option value="<?= e($equipement) ?>" selected disabled>Equipement indisponible</option>
    <?php endif; ?>
    <?php foreach ($equipements as $eq): ?>
      <option value="<?= (int) $eq['id'] ?>" <?= $equipement === (string) $eq['id'] ? 'selected' : '' ?>><?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
    <?php endforeach; ?>
  </select>
  </div>

  <div class="row">
  <div class="col-md-6 mb-3">
  <label class="form-label" for="date_sortie">Date de sortie</label>
  <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($dateSortie) ?>" required>
  </div>

  <div class="col-md-6 mb-3">
  <label class="form-label" for="date_retour">Retour prévu</label>
  <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>" required>
  </div>
  </div>

  <div class="mb-3">
  <label class="form-label" for="remarques">Remarques</label>
  <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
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
