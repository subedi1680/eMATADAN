<?php require __DIR__ . "/ballot.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMATADAN | Add candidate</title>
    <link rel="stylesheet" href="addcandidate.css">
    <link rel="icon" href="eMATADAN.png" type="image/icon type">
    <link rel="stylesheet" href="hosted.css">
</head>
<body>
<?php navigation(); ?>
<div class="add_candidates">
        <form method="post" action="addcandidate.php" class="form">
            <?php csrf(); ?><input type="hidden" name="action" value="add"><p>Use fictional names only.</p><label for="candidate_name">Candidate Name</label><br>
            <input type="text" class="input-field" id="candidate_name" name="candidate_name" maxlength="30" required><br>

            <label for="position">Position</label><br>
            <input type="text" class="input-field" id="position" name="position" maxlength="20" required><br>
            <button type="submit" class="button">Submit</button>
        </form>
    </div>
</body>
</html>
