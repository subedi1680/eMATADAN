<?php require __DIR__ . "/ballot.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMATADAN | Practice election</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="eMATADAN.png" type="image/icon type">
    <link rel="stylesheet" href="hosted.css">
</head>
<body>
<?php navigation(); ?>
<div class="container">
        <div class="intro">
            <img src="eMATADAN.png">
            <div class="text"><h1>Voting is not only our right it is our power.</h1></div>
        </div>
        <div class="login-box"><div class="form"><p id="heading">eMATADAN</p><p>Choose a guest role to try a practice election. No account or ID is needed.</p><div class="actions"><a href="voter.php">Voter</a><a href="admin_dashboard.php">Admin</a></div><a href="result.php">See results</a></div></div></div>
</body>
</html>
