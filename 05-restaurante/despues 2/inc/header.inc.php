<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredientes</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    .banner {
        height: 300px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        display: flex;
        align-items: center;
        justify-content: center;

        position: relative;
        color: #fff;
    }

    /* Dark overlay for better text contrast */
    .banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
    }

    .banner-content {
        position: relative;
        text-align: center;
        padding: 20px;
    }

    .banner-content h1 {
        margin: 0;
        font-size: 2.2rem;
    }

    .banner-content p {
        margin-top: 8px;
        font-size: 1.1rem;
        opacity: 0.9;
    }
    </style>
</head>
<body>
    <main>
    <!--menu-->
    <a href="nuestra-mision.php">Nuestra Mision</a>
    <a href="ingredientes.php">Ingredientes</a>