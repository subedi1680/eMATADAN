<?php require __DIR__.'/ballot.php'; startPage('Practice election'); ?>
<section class="hero">
  <div>
    <span class="eyebrow">Practice election</span>
    <h1>One seat.<br>One vote.</h1>
    <p>Choose a club representative and see how your vote changes the count. No ID or account needed.</p>
    <a class="primary" href="<?= isset($_SESSION['vote']) ? 'result.php' : 'voter.php' ?>"><?= isset($_SESSION['vote']) ? 'See your results' : 'Open the ballot' ?> <span>→</span></a>
  </div>
  <img src="vote.svg" alt="">
</section>
<section class="links">
  <a href="result.php"><strong>Election results <span>↗</span></strong><p>Compare vote totals and percentages.</p></a>
  <a href="admin_dashboard.php"><strong>Manage candidates <span>↗</span></strong><p>Add or remove fictional candidates.</p></a>
</section>
<?php finishPage(); ?>
