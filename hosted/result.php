<?php require __DIR__ . "/ballot.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMATADAN | Results</title>
    <link rel="stylesheet" href="result.css">
    <link rel="stylesheet" href="hosted.css">
</head>
<body>
<?php navigation(); ?>
<h2>Results</h2>
<div class="candidates">
<table>
            <tr>
                <th>S.N.</th>
                <th>Candidate Name</th>
                <th>Candidate Position</th>
                <th>Votes</th>
            </tr>
            <?php rows("results"); ?>
        </table>
</div>
</body>
</html>
