<?php require __DIR__.'/ballot.php'; startPage('Manage'); ?>
<section class="panel">
  <span class="eyebrow">Club representative</span>
  <h1>Manage candidates</h1>
  <p>Practice with 2 to 25 fictional candidates. Removing a candidate also removes their sample votes.</p>
  <?php foreach ($_SESSION['candidates'] as $id => [$name]): ?>
    <div class="row">
      <strong><?= escape($name) ?></strong>
      <?php if ($id === ($_SESSION['vote'] ?? null)): ?>
        <small>Your vote</small>
      <?php else: ?>
        <form method="post">
          <?php csrf(); ?><input type="hidden" name="id" value="<?= $id ?>">
          <button aria-label="Remove <?= escape($name) ?>" name="action" value="remove" <?= count($_SESSION['candidates']) < 3 ? 'disabled' : '' ?>>Remove</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if (count($_SESSION['candidates']) < 25): ?><a class="primary" href="addcandidate.php">+ Add candidate</a><?php endif; ?>
</section>
<?php finishPage(); ?>
