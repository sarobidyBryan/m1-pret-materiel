<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$titre = 'Equipements';
$pageActive = 'liste';
include __DIR__ . '/inc/header.php';
?>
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

<?php include __DIR__ . '/inc/footer.php'; ?>
