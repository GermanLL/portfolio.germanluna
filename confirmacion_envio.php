<?php
$pagina = "contacto";
?>
<!DOCTYPE html>
<html lang="es" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap/css/bootstrap.min.css">
    <script src="css/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body id="contacto" class="d-flex flex-column h-100">
<header class="container">
        <?php include_once "menu.php"; ?>
</header>
<main class="container">
        <div class="row">
            <div class="col-12 pt-1 pb-4 pt -sm-5">
                <h1>Gracias por contactarte.</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12 pb-5">
                <p>Te estare respondiendo a la brevedad.</p>
            </div>
        </div>
</main>
<footer class="container mt-auto py-4">
        <div class="row">
            <div class="col-sm-3 col-12">
                <a href="https://github.com/GermanLL"><i class="fa-brands fa-github"></i></a>
                <a href="https://linkedin.com/in/germandevluna"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <div class="col-sm-3 col-12">
                Academia <a href="https://depcsuite.com">DePC Suite</a>
            </div>
            <div class="col-sm-3 col-12">
                <a href="mailto:germanluna@outlook.com">germanluna@outlook.com</a>
            </div>
        </div>
        <a href="https://api.whatsapp.com/send?phone=541122522121" target="_blank"><i class="fa-brands fa-whatsapp px-3 pt-3 pb-4"></i></a>
</footer>
</body>

</html>