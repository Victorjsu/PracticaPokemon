<?php
    session_start();
    if ((!isset($_SESSION['nombreUser']) && !isset($_SESSION['rol'])) || $_SESSION['rol']!=0){
        header("LOCATION:../");
    }
?>