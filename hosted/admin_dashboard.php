<?php require __DIR__ . "/ballot.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMATADAN | Admin</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="icon" href="eMATADAN.png" type="image/icon type">
    <link rel="stylesheet" href="hosted.css">
</head>
<body>
<?php navigation(); ?>
<h2>Admin</h2>
<div class="actions"><a href="addcandidate.php">Add candidate</a></div><div class="candidates">
<table>
                    <tr>
                        <th>S.N.</th>
                        <th>Candidate Name</th>
                        <th>Candidate Position</th>
                        <th>Action</th>
                    </tr>
                    <?php rows("remove"); ?>
                </table>
</div>
</body>
</html>
