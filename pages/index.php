<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Login</h2>

    <form action="traitementLogin.php" method="get">

        <div class="mb-3">
            <label class="form-label">ETU</label>
            <input type="text" 
                   name="etu" 
                   placeholder="ETU001000" 
                   value="ETU001000"
                   class="form-control">
        </div>

        <input type="submit" 
               value="Se connecter" 
               class="btn btn-primary">

    </form>

</div>

