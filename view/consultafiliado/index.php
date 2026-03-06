<?php
require_once __DIR__ . '/../../config/conexion.php';
?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="colorlib.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="icon" type="image/png" href="https://cccasanare.co/wp-content/uploads/2022/09/cccban.png">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,800" rel="stylesheet" />
    <link href="<?= \Conectar::ruta() ?>public/css/custom/main.search.afiliado.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link href=" https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css " rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body data-base-url="<?= \Conectar::ruta() ?>">
    <div id="stepone" class="s006">
        <form id="miForm" method="POST">
            <fieldset>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h1><strong>Consulta tu credencial de afiliado</strong></h1>
                        </div>
                        <div class="inner-form">
                            <div class="input-field">
                                <button class="btn-search" type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#000000">
                                        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path>
                                    </svg>
                                </button>
                                <div class="col-md-12">
                                    <input id="searchmatafiliado" name="searchmatafiliado" type="text" inputmode="numeric" pattern="\d*" maxlength="20" placeholder="Ingrese el numero de matricula, nit, identificación" value="" />
                                </div>
                            </div>
                            <div class="col-md-12 text-center">
                                <p class="card-text">Esta consulta permite conocer, si eres afilado.</p>
                                <button type="button" id="consultar" style="width: 100%; max-width:250px;" class="btn btn-danger mb-4">Consultar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
    <div id="steptwo" style="display: none; padding-top: 200px;">
        <div class="card" data-state="#about" id="result">
            <div id="contenidoParaConvertir">

                <div class="card-header">
                    <div class="card-cover" style="background-image: url('https://cccasanare.co/wp-content/uploads/2024/02/fondo-afiliadoccc.png')">
                    </div>
                    <img class="card-avatar" src="<?= \Conectar::ruta() ?>public/img/logosoyafiliado.svg" alt="avatar" />
                    <h1 class="card-fullname" id="nomafiliado"></h1>
                    <h2 class="card-jobtitle" id="nitafiliado"></h2>
                </div>
                <div class="card-main">
                    <div class=" is-active" id="about">
                        <div class="card-content">
                            <div class="alert alert-success" role="alert">
                                <strong>
                                    <p class="card-desc " style="text-align: center;" id="estadoafi"></p>
                                </strong>
                            </div>
                            <p class="qrImage" style="text-align: center; "></p>
                        </div>
                    </div>
                    <div class="card-section" id="experience">
                        <div class="card-content">
                            <div class="card-subtitle">AFILIADOS BENEFICIOS</div>
                            <div class="card-timeline">
                                <div class="card-item" data-year="">
                                    <p style="text-align: justify;">Los afiliados a la Cámara de Comercio de Casanare son empresarios de distintos sectores, reconocidos por su reputación y visión, que voluntariamente se unen a nuestra Red de Afiliados buscando potenciar sus negocios. Motivados por los beneficios exclusivos y un ambiente de confianza, se comprometen con los programas y proyectos que ofrecemos, buscando un trato preferencial y colaboración para el crecimiento empresarial.</p>
                                    <div class="card-item-title">
                                        <a class="boton-estilizado" href="https://cccasanare.co/afiliados/" target="_blank" rel="noopener">Ver beneficios</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-section" id="contact">
                        <div class="card-content">
                            <div class="card-subtitle">INFORMACIÓN</div>
                            <br>
                            <div class="card-contact-wrapper">
                                <div class="card-contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M64 464c-8.8 0-16-7.2-16-16V64c0-8.8 7.2-16 16-16H224v80c0 17.7 14.3 32 32 32h80V448c0 8.8-7.2 16-16 16H64zM64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V154.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0H64zm56 256c-13.3 0-24 10.7-24 24s10.7 24 24 24H264c13.3 0 24-10.7 24-24s-10.7-24-24-24H120zm0 96c-13.3 0-24 10.7-24 24s10.7 24 24 24H264c13.3 0 24-10.7 24-24s-10.7-24-24-24H120z" />
                                    </svg>
                                    <p id="nombreafi"></p>
                                </div>
                                <div class="card-contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                                    </svg>
                                    <p id="tporganizacion"></p>

                                </div>

                                <div class="card-contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M64 112c-8.8 0-16 7.2-16 16v22.1L220.5 291.7c20.7 17 50.4 17 71.1 0L464 150.1V128c0-8.8-7.2-16-16-16H64zM48 212.2V384c0 8.8 7.2 16 16 16H448c8.8 0 16-7.2 16-16V212.2L322 328.8c-38.4 31.5-93.7 31.5-132 0L48 212.2zM0 128C0 92.7 28.7 64 64 64H448c35.3 0 64 28.7 64 64V384c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V128z" />
                                    </svg>
                                    <p id="afiemail"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-buttons">
                        <button data-section="#about" class="is-active">INICIO</button>
                        <button data-section="#experience">BENEFICIOS</button>
                        <button data-section="#contact">INFO</button>
                    </div>
                </div>
            </div>
        </div>
        <div style="text-align: center; padding: 20px;">
            <button class="boton-estilizado" id="descargarImagen">Descargar</button>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js "></script>
    <script src="<?= \Conectar::ruta() ?>public/js/custom/consultafiliados.js"></script>
</body>

</html>
