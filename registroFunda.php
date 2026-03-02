<?php
error_reporting(0);
$msg = "";

/* INSERTAR REGISTROS EN LA TABLA */
$existencia = $_POST["existencia"];
$marca = $_POST["marca"];
$modelo = $_POST["modelo"];
$color = $_POST["color"];
$ubicacion = $_POST["ubicacion"];
$imagen = $_POST["imagen"];
$tabla = "fundas";

if (isset($_POST['marca'])) {

    $filename = $_FILES["imagen"]["name"];
    $tempname = $_FILES["imagen"]["tmp_name"];
    $folder = "./img/bdd/" . $filename;

    include "conexion.php";

    // Get all the submitted data from the form
    $campos = 'existencia, marca, modelo, color, ubicacion, imagen';
    $variables = "$existencia, '$marca', '$modelo', '$color', '$ubicacion', '$filename'";
    $_GUARDAR_SQL = "INSERT INTO $tabla ($campos) VALUES ($variables)";
    mysqli_query($conn, $_GUARDAR_SQL);


    // Now let's move the uploaded image into the folder: image
    if (move_uploaded_file($tempname, $folder)) {
        echo "<h3>&nbsp; Image uploaded successfully!</h3>";
    } else {
        echo "<h3>&nbsp; Failed to upload image!</h3>";
    }
}


header("Location: index.php"); 
