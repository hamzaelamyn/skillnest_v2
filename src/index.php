<?php

include __DIR__ . '/config/database.php';

$user = "Takachii";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Page</title>
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($user) ?>!</h1>
</body>
</html>