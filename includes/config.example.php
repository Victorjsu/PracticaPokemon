<?php
    $servidor="";
    $user="";
    $clave="";
    $basededatos="";
    
    //Establecimiento de la conexión al servidor localhost, 
    //con el usuario root y sin clave
    $conn= mysqli_connect($servidor,$user,$clave);

    //Seleccionamos la base de datos empresa
    mysqli_select_db($conn,$basededatos);
    //Imprimimos si hay algún error
    echo mysqli_error($conn);

    // Cotejamiento
    mysqli_query($conn,"SET NAMES 'utf8'");
    //Imprimimos si hay algún error
    echo mysqli_error($conn);
?>