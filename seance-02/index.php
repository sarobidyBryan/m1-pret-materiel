<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$requete = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
$comptes = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
foreach ($requete as $ligne) {
    $comptes[$ligne['etat']] = $ligne['nombre'];
}

$titre = 'Accueil';
$pageActive = 'accueil';
include __DIR__ . '/inc/header.php';
?>
<main class="container my-4">
  <h1>Tableau de bord</h1>
  <table class="table table-striped">
    <thead>
      <tr><th>Etat</th><th>Nombre d'equipements</th></tr>
    </thead>
    <tbody>
      <?php foreach ($comptes as $etat => $nombre): ?>
        <tr><td><?= e($etat) ?></td><td><?= (int) $nombre ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
