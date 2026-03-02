<?php

include_once("conexion.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de fundas</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="fontawesome-free-6.5.1-web/fontawesome-free-6.5.1-web/css/all.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/select2.min.css">
</head>

<body>

    <head>
        <nav>
            <ul class="menu">
                           <li><a href="index.php">Registro</a></li>
                <li><a href="consulta.html">Consulta</a></li>
                <li><a href="registroFundas.php">Registros</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </nav>
    </head>

    <body>
        <header>
            <h2>Registrar fundas</h2>
            <form action="registroFunda.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-2 col-xs-12">
                        <label for="existencia">Existencia</label>
                        <input type="number" value="1" name="existencia" class="form-control" />
                    </div>
                
                    <div class="col-md-5 col-xs-12">
                        <label for="marca">Marca</label>
                        <select name="marca" class="select form-control" >
                            <option value="">Selecciona una opcion</option>
                            <?php
                            $ventasTotales = "SELECT * FROM marca ";
                            $resultado = mysqli_query($conn, $ventasTotales);
                            while ($mostrar = mysqli_fetch_array($resultado)) {
                                $id = $mostrar["idMarca"];
                                $descripcion = $mostrar["nombre"];
                            ?>
                                <option value="<?php echo $id; ?>">
                                    <?php echo $descripcion ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="modelo">Modelo</label>
                        <input type="text" name="modelo" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="color">Color</label>
                        <input type="text" name="color" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="ubicacion">Ubicación</label>
                        <input type="text" name="ubicacion" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label for="imagen">Imagen</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*" required class="form-control">
                    </div>
                    <div class="col-md-12">

                        <button class="form-control">Registrar</button>
                    </div>
                </div>


                </section>
        </header>


    </body>
    <footer>

    </footer>

        <script src="js/jquery-3.7.1.js"></script>

    <script src="js/bootstrap.min.js"></script>

    <script src="js/datatables.min.js"></script>
    <script src="js/dataTables.responsive.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="js/index.js"></script>
</body>

</html>