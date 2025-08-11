<?php
$pagina = "sobre-mi";
?>
<!DOCTYPE html>
<html lang="es" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre mí</title>
    <link rel="shortcut icon" href="images/icons8-favicon-32.png" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap/css/bootstrap.min.css">
    <script src="css/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body id="sobre-mi" class="d-flex flex-column h-100">
    <header class="container">
        <?php include_once "menu.php"; ?>
    </header>
    <main>
        <section id="bio" class="container">
            <div class="row">
                <div class="col-12 col-sm-7">
                    <h1 class="col-12 py-5">Sobre mí</h1>
                    <p><strong>Hola, soy Germán Luna, desarrollador web. Actualmente, me encuentro buscando una posición que me permita aplicar mis conocimientos y habilidades, así como colaborar eficazmente con otros profesionales del sector.</strong></p>
                    <a href="contacto.php" class="btn btn-rojo my-5 d-none d-sm-block w-25">Enviar mensaje</a>
                </div>
                <div class="col-10 col-sm-3 py-5 pe-5 d-none d-sm-block">
                    <img src="images/prueba3.jpg" alt="German" class="img-fluid">
                </div>
                <div class="col-6 d-sm-block d-sm-none py-3">
                    <img src="images/prueba3.jpg" alt="German" class="img-fluid">
                </div>
                <div class="col-6 d-sm-block d-sm-none py-3">
                    <a href="contacto.php" class="btn btn-rojo my-5 d-sm-block d-sm-none">Enviar mensaje</a>
                </div>
            </div>
        </section>
<section id="stack">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="py-5">Stack tecnológico</h2>
            </div>

            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">HTML</h3>
                    <i class="fa-brands fa-html5 pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">CSS</h3>
                    <i class="fa-brands fa-css3-alt pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Javascript</h3>
                    <i class="fa-brands fa-js pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Bootstrap</h3>
                    <i class="fa-brands fa-bootstrap pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">VUE.JS</h3>
                    <i class="fa-brands fa-vuejs pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Git</h3>
                    <i class="fa-brands fa-git pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Laravel</h3>
                    <i class="fa-brands fa-laravel pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">PHP</h3>
                    <i class="fa-brands fa-php pb-5"></i>
                </div>
            </div>

            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">API Rest</h3>
                    <i class="fa-solid fa-gears pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Apache</h3>
                    <i class="fa-solid fa-server pb-5"></i>
                </div>
            </div>
            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">Python</h3>
                    <i class="fa-brands fa-python pb-5"></i>
                </div>
            </div>

            <div class="col-6 col-sm-2">
                <div class="tecnologia mb-4">
                    <h3 class="pt-5 pb-1">MySQL</h3>
                    <i class="fa-solid fa-database pb-5"></i>
                </div>
            </div>
        </div>
    </div>
</section>
        <section id="experiencia" class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="pt-5 pb-4">Experiencia laboral</h2>
        </div>
    </div>
    <div class="row shadow">
        <div class="col-sm-2 d-none d-sm-block p-5">
            <img src="images/logo-depcsuite.svg" alt="DEPCSUITE" class="img-fluid">
        </div>
        <div class="col-sm-10 col-12 my-3">
            <h3>Programador Full Stack</h3>
            <h4>DePC Software Factory</h4>
            <h5>01/2025 - Presente, Remoto.</h5>
            <ul>
                <li>Creé y mantuve aplicaciones web escalables utilizando PHP, aplicando principios de diseño para asegurar un código robusto y mantenible.</li>
                <li>Implementé nuevas funcionalidades y optimicé el rendimiento de sistemas existentes, trabajando con el framework Laravel.</li>
                <li>Colaboré con el equipo de diseño para integrar interfaces de usuario dinámicas y responsivas, utilizando HTML5, CSS3 y JavaScript.</li>
                <li>Diseñé y gestioné bases de datos relacionales, principalmente con MySQL, optimizando consultas para mejorar la eficiencia de las aplicaciones.</li>
                <li>Utilicé Git para el control de versiones, participando en la colaboración y revisión de código en un entorno de desarrollo ágil.</li>
            </ul>
        </div>
    </div>
</section>
        <section id="formacion" class="container">
            <div class="row">
                <div class="col-12 pt-5 pb-4">
                    <h2>Formación académica</h2>
                </div>
            </div>
            <div class="row shadow bg-white rounded p-1">
                <div class="col-12 col-sm-6">
                    <div class="row">
                        <div class="col-2 py-3 my-auto d-none d-sm-block">
                            <img src="images/logo-depcsuite.svg" class="img-fluid baw" title="depcsuite">
                        </div>
                        <div class="col-12- col-sm-10 p-3">
                            <h3>Programador Full Stack PHP/Laravel</h3>
                            <h4>DEPCSUITE SA</h4>
                            <h5>2025</h5>
                            
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="row">
                        <div class="col-2 py-3 my-auto d-none d-sm-block">
                            <img src="images/logo-depcsuite.svg" class="img-fluid baw" title="depcsuite">
                        </div>
                        <div class="col-12- col-sm-10 p-3">
                            <h3>Programador Full Stack React.js/Node.js + IA</h3>
                            <h4>DEPCSUITE SA</h4>
                            <h5>Actualmente cursando</h5>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="row">
                        <div class="col-2 py-3 my-auto d-none d-sm-block text-center">
                            <i class="fa-solid fa-globe" alt="depcsuite"></i>
                        </div>
                        <div class="col-12- col-sm-10 p-3">
                            <h3>Programador Web</h3>
                            <h4>SICO Informatica</h4>
                            <h5>2025</h5>
                           
                        </div>
                    </div>
                </div>
                 <div class="col-12 col-sm-6">
                    <div class="row">
                        <div class="col-2 py-3 my-auto d-none d-sm-block text-center">
                            <i class="fa-solid fa-globe" alt="depcsuite"></i>
                        </div>
                        <div class="col-12- col-sm-10 p-3">
                            <h3>Programador Python</h3>
                            <h4>DEPCSUITE SA</h4>
                            <h5>2025</h5>
                            
                        </div>
                    </div>
                </div>

            </div>
            </div>
            <div class="row">
                <div class="col-12 pt-5 pb-4">
                    <h2></h2>
                </div>
            </div>
        </section>
       
        <section id="idiomas" class="container mb-5">
            <div class="container">
                <div class="row py-5 mx-0">
                    <div class="col-sm-6 col-12 pb-3 pb-sm-0">
                        <div class="row mr-sm-1 bg-white card-idioma shadow me-sm-1">
                            <div class="col-4 text-center card">
                                <i class="fas fa-comment-alt"></i>
                            </div>
                            <div class="col-8 p-5 pb-3">
                                <h2>IDIOMAS</h2>
                                <ul>
                                    <li>INGLÉS - Intermediate B2</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="row ml-sm-2 bg-white card-idioma shadow ms-sm-1">
                            <div class="col-4 text-center card">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="col-8 p-5">
                                <h2>HOBBIES</h2>
                                <ul>
                                    <li>Pasear en Bicicleta</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      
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