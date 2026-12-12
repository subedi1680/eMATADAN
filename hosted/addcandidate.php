<?php require __DIR__.'/ballot.php'; startPage('Add candidate'); ?>
<section class="panel">
  <span class="eyebrow">Club representative</span>
  <h1>Add a candidate</h1>
  <form method="post">
    <?php csrf(); ?>
    <label for="name">Fictional candidate name</label>
    <input type="text" id="name" name="candidate_name" minlength="2" maxlength="40" autocomplete="off" required>
    <button class="primary" name="action" value="add">Add candidate</button>
    <a href="admin_dashboard.php">Cancel</a>
  </form>
</section>
<?php finishPage(); ?>
