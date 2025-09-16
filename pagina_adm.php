<?php
    require'modelo/conexion.php';

    session_start();

    if(isset($_SESSION['username']))
    {
        $nombre_usuario = $_SESSION['username'];
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Feria De Universidades Colegio San Jose De Guanenta</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">


    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
<!--
    
TemplateMo 559 Zay Shop

https://templatemo.com/tm-559-zay-shop

-->
</head>

<body>
    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i> 
                    <span class="navbar-sm-brand text-light text-decoration-none" href="">feriadeuniversidades@colegioguanenta.edu.co</span>

                </div>

            </div>
        </div>
    </nav>
    <!-- Close Top Nav -->


        <!-- Header -->
        <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="navbar-brand text-success logo h1 align-self-center" href="index.html">
                <img src="assets/css/img/logoferia.png" alt="" height="50px">
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Inicio</a>
                        </li>


                    </ul>
                </div>
                <div class="navbar align-self-center d-flex">
                    <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                            <div class="input-group-text">
                                <i class="fa fa-fw fa-search"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <a class="text-light" href="https://www.facebook.com/colegiosanjosedeguanenta" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                        <a class="text-light" href="https://www.instagram.com/colegioguanenta/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>


                    </div>


                </div>
            </div>

        </div>
    </nav>
    <!-- Close Header -->
    
    <br>


 <div class="pag_adm">
        <h1 class="h1 text-success"><b>Pagina</b> Administrador</h1>
    <hr>
    <?php
       echo 'Usuario: '.$nombre_usuario;
    ?>
    <hr>
    <br>
    <button><a href="registrar_acompañante.php">Registrar acompañante</a></button>
    <br>
    <br>
    <button><a href="registrar_administrador.php">Registrar administrador</a></button>
    <br>
    <br>
    <button><a href="registrar_apoyo.php">Registrar apoyo</a></button>
    <br>
    <br>
    <button><a href="registrar_colegio.php">Registrar colegio</a></button>
    <br>
    <br>
    <button><a href="registrar_delegado.php">Registrar delegado</a></button>
    <br>
    <br>
    <button><a href="registrar_docente.php">Registrar docente</a></button>
    <br>
    <br>
    <button><a href="registrar_estudiante.php">Registrar estudiante</a></button>
    <br>
    <br>
    <button><a href="registrar_guia.php">Registrar guia</a></button>
    <br>
    <br>
    <button><a href="registrar_ruta.php">Registrar ruta</a></button>
    <br>
    <br>
    <button><a href="registrar_universidad.php">Registrar universidad</a></button>
    <br>
    <br>
    <button><a href="pagina_cons.php">Consultas</a></button>
    <br>
    <br>
    <hr>

    <button><a href="cerrar_sesion.php">cerrar_sesion</a></button>

 </div>
 <br>



     <!-- Start Footer -->
     <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="footer-widget mb-100">
                    <div class="widget-title">
                        <a><center><strong>Sedes</strong></center></a>
                    </div>
                    <nav>
                        <ul class="useful-links">
                            <center><a href="https://goo.gl/maps/AZqRmFQoNJK5D77Y7">📍Sede A (Principal)</a>
                            <br>
                            <a href="https://goo.gl/maps/XMf9B3CVrnxaZDJw9">📍Sede B (Carlos Martínez)</a>
                            <br>
                            <a href="https://goo.gl/maps/7Cw97EPciKGPBa1P9">📍Sede C (Pablo VI)</a>
                            <br>
                            <a href="https://goo.gl/maps/mZKrQjZrr1b9RHox6">📍Sede D (Sagrada Familia)</a>
                            <br>
                            <a href="https://goo.gl/maps/EeeFQKEDSopTjKQC8">📍Sede E (Rodolfo González)</a></center>
                        </ul>
                    </nav>
                </div>

                
            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.facebook.com/colegiosanjosedeguanenta"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/colegioguanenta/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                       
                    </ul>
                </div>
                <div class="col-auto">

            </div>
        </div>

        <div class="footer-dev">
            <div class="container text-center">
              <span class="arrow-left">→→</span>
              <a href="pag_desarrolladores.html" class="btn btn-success btn-sm mx-2">
                Desarrolladores
              </a>
              <span class="arrow-right">←←</span>
            </div>
          </div>
          

    </footer>
    <!-- End Footer -->

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <!-- End Script -->
</body>

</html>
