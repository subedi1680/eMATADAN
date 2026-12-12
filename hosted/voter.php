<?php require __DIR__ . "/ballot.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMATADAN | Voter</title>
    <link rel="stylesheet" href="stylevot.css">
    <link rel="icon" href="eMATADAN.png" type="image/icon type">
    <link rel="stylesheet" href="hosted.css">
</head>
<body>
<?php navigation(); ?>
<h2>Voter</h2>
<p class="notice">Choose one representative. Reset the election to vote again.</p><div class="candidates">
<table>
                    <tr>
                        <th>S.N.</th>
                        <th>Candidate Name</th>
                        <th>Candidate Position</th>
                        <th>Action</th>
                    </tr>
                    <?php rows("vote"); ?>
                </table>
</div>
</body>
</html>
