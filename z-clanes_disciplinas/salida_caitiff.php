<?php
require_once("./funciones.php");

$clan=$_GET["clan"];
$exp=$_GET["exp"];
$disciplinas=unserialize($_GET["parametros2"]);

echo "Clan: ".$clan;
echo "<br>";
echo "Exp: ".$exp;
echo "<br>";
echo "Disciplinas:";

foreach($disciplinas as $key => $valor){
    echo "<br>-".$valor;
}

echo "<br>";
echo "<br>";
?>


<a href="./formulario_ini">Volver</a>