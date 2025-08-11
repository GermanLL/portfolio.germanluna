<?php
$pagina = "contacto";

if($_POST){
	$nombre = $_POST["txtNombre"];
	$correo = $_POST["txtCorreo"];
	$telefono = $_POST["txtTelefono"];
	$mensaje = $_POST["txtMensaje"];


	$para = "germanluna@outlook.com";
	$titulo = 'Recibiste un mensaje desde tu Web';

	$cuerpo = "
	Nombre: $nombre <br>
	Correo: $correo <br>
	Telefono: $telefono <br>
	Mensaje: $mensaje <br>
	";

	
	$cabeceras = 'MIME-Version: 1.0' . "\r\n";
	$cabeceras .= 'Content-type: text/html; charset=UTF-8' . "\r\n";


	$cabeceras .= 'To: germanluna@outlook.com' . "\r\n";
	$cabeceras .= 'From: german@germanluna.com' . "\r\n";

	mail($para, $titulo, $cuerpo, $cabeceras);
	header ("Location: confirmacion_envio.php");
}

?>
<!DOCTYPE html>
<html lang="es" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="shortcut icon" href="images/icons8-favicon-32.png" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap/css/bootstrap.min.css">
    <script src="css/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body id="contacto" class="d-flex flex-column h-100">
    <header class="container">
        <?php include_once "menu.php";?>
    </header>
    <main class="container">
        <div class="row">
            <div class="col-12 py-5">
                <h1>Contacto</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-6">
                <p>Te invito a que te contactes enviándome un mensaje o bien por whatsapp.</p>
            </div>
            <div class="col-12 col-sm-6">
                <form action="" method="POST">
                    <div class="pb-3">
                        <input type="text" id="txtNombre" name="txtNombre" placeholder="Nombre" class="form-control shadow">
                    </div>
                    <div class="pb-3">
                        <input type="email" id="txtCorreo" name="txtCorreo" placeholder="Correo" class="form-control shadow">
                    </div>
                    <div class="pb-3">
                        <input type="tel" id="txtTelefono" name="txtTelefono" placeholder="Teléfono/Whatsapp"
                            class="form-control shadow">
                    </div>
                    <div class="pb-3">
                        <textarea name="txtMensaje" id="txtMensaje" class="form-control shadow" placeholder="Escribe aquí tu mensaje"></textarea>
                    </div>
                    <div class="pb-3">
                        <button class="btn btn-blanco px-3">ENVIAR</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <footer class="container mt-auto py-4">
        <div class="row">
            <div class="col-sm-3 col-12">
                <a href="https://github.com/GermanLL"><i class="fa-brands fa-github"></i></a>
                <a href="https://linkedin.com/in/germanluisluna"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <div class="col-sm-3 col-12">
                Academia <a href="https://depcsuite.com">DePC Suite</a>
            </div>
            <div class="col-sm-3 col-12">
               <a href="mailto:germanluna@outlook.com">germanluna@outlook.com</a>
            </div>
        </div>
        <a href="https://api.whatsapp.com/send?phone=34653281728" target="_blank"><i class="fa-brands fa-whatsapp px-3 pt-3 pb-4"></i></a>
    </footer>
</body>

</html>