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
    <link rel="stylesheet" href="css/datatables.min.css">
    <link rel="stylesheet" href="css/responsive.dataTables.min.css">

    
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
            <h2>Registro de fundas</h2>
        </header>

        <section class="tbl">
            <table id="myTable2" class="display responsive nowrap" style="width: 100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Existencia</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Color</th>
                        <th>Ubicacion</th>
                        <th>Imagen</th>
                        <th>Fecha</th>
                        <th>Descarga</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $consulta = "select * from fundas f 
                            JOIN marca m ON f.marca  = m.idMarca;
                          ";
                    /*  WHERE YEAR(fecha_alta) = 2024 */
                    /* WHERE fecha_alta >= DATE(NOW()) */
                    $resultado = mysqli_query($conn, $consulta);
                    while ($mostrar = mysqli_fetch_array($resultado)) {
                    ?>
                        <tr>
                            <td><?php echo $mostrar['idFunda'] ?></td>
                            <td><?php echo $mostrar['existencia']?></td>
                            <td><?php echo $mostrar['marca'] ?></td>
                            <td><?php echo $mostrar['modelo'] ?></td>
                            <td><?php echo $mostrar['color'] ?></td>
                            <td><?php echo $mostrar['ubicacion'] ?></td>
                            <td><?php echo $mostrar['imagen'] ?></td>
                            <td><?php echo $mostrar['fecha'] ?></td>
                            
                            <td>
                                <a href="reportes.php?idNota=<?= $mostrar['idFunda'] ?>" target="_blank"><i
                                        class="fa-solid fa-file-pdf"></i></a>
                            </td>
                            <td>
                                <a href="editarNotas.php?updNotas=<?= $mostrar['idFunda'] ?>"><i class="fa-solid fa-pen"></i></a>
                            </td>
                            <td>
                                <a href="#"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>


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