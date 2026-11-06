<?php
    session_start();
    
    include("../includes/conexion.php");
    //Lógica del fichero
    $consulta="Select * from productos";

    $result=mysqli_query($conn,$consulta);

    while ($row=mysqli_fetch_array($result)){
        $ruta=$row['img'];
        echo "<img src=$ruta width='250'><br>";
        echo "<strong>Nº: </strong>".$row['id_carta']."<br>";
        echo "<strong>Nombre: </strong>".$row['nombre']."<br>";
        echo "<strong>Tipo: </strong>".$row['tipo']."<br>";
        echo "<strong>Generación: </strong>".$row['generacion']."<br>";
    }


    //Cerramos la conexión
    mysqli_close($conn);
    ?>