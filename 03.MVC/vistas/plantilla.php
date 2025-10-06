<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo MVC</title>

    <!--CSS-->
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--JS-->
    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Latest compiled FontAwesome -->
    <script src="https://kit.fontawesome.com/040e26c1df.js" crossorigin="anonymous"></script>

</head>

<body>

    <!--LOGO-->
    <div class="container-fluid">
        <h3 class="text-center py-3">LOGO</h3>
    </div>

    <!--BOTONERA-->

    <div class="container-fluid bg-light">
        <div class="container">
            <ul class="nav nav-justified py-2 nav-pills">
                <li class="nav-item">
                    <a href="registro.html" class="nav-link">Registro</a>
                </li>
                <li class="nav-item">
                    <a href="ingreso.html" class="nav-link">Ingreso</a>
                </li>
                <li class="nav-item">
                    <a href="index.html" class="nav-link active">Inicio</a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">Salir</a>
                </li>
            </ul>
        </div>
    </div>


    <!--CONTENIDO-->

    <div class="container-fluid py-5">
        <div class="container">

            <?php include "vistas/paginas/inicio.php"; ?>
            
        </div>
    </div>

</body>

</html>