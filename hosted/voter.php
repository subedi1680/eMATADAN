<?php require __DIR__.'/ballot.php'; startPage('Vote'); ?>
<section class="panel">
  <span class="eyebrow">Practice ballot</span>
  <h1>Club representative</h1>
  <?php if (isset($_SESSION['vote'])): ?>
    <p>You’ve already voted. Reset the election to try again.</p>
    <a class="primary" href="result.php">View results →</a>
  <?php else: ?>
    <form method="post">
      <?php csrf(); ?>
      <fieldset>
        <legend>Select one candidate, then cast your vote.</legend>
        <?php foreach ($_SESSION['candidates'] as $id => [$name]): ?>
          <label class="row"><input type="radio" name="id" value="<?= $id ?>" required> <?= escape($name) ?></label>
        <?php endforeach; ?>
      </fieldset>
      <button class="primary" name="action" value="vote">Cast practice vote →</button>
    </form>
  <?php endif; ?>
</section>
<?php finishPage(); ?>
