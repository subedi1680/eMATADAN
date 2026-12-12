<?php
require __DIR__.'/ballot.php';
startPage('Results');
$candidates = $_SESSION['candidates'];
uasort($candidates, fn($a,$b) => $b[1] <=> $a[1]);
$total = array_sum(array_column($candidates,1));
?>
<section class="panel">
  <span class="eyebrow">Club representative</span>
  <h1>Election results</h1>
  <p><?= $total ?> practice votes · <?= count($candidates) ?> candidates</p>
  <?php foreach ($candidates as $id => [$name,$votes]):
    $percent = $total ? round(100*$votes/$total, 1) : 0; ?>
    <div class="result">
      <div><strong><?= escape($name) ?></strong> <?php if ($id === ($_SESSION['vote'] ?? null)): ?><small>Your vote</small><?php endif; ?>
      <span><?= $votes ?> votes · <?= $percent ?>%</span></div>
      <progress aria-label="<?= escape($name) ?>" max="100" value="<?= $percent ?>"></progress>
    </div>
  <?php endforeach; ?>
  <a class="primary" href="/">Back to home</a>
</section>
<?php finishPage(); ?>
