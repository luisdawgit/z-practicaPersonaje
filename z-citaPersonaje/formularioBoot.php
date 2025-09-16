<?php
    require_once("./funciones.php");
    $listaDis=clanesyDisciplinas();
    
    $datotexto= $_POST["datotexto"];
    echo "Entonces el personaje dijo: ".$datotexto;//Siempre debe ser "echo", no "return".
    /*
    */