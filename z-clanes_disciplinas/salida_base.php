<?php
require_once("./funciones.php");
$clan=$_GET["clan"];

echo "Clan: ".$clan;
echo "<br>";
echo "Disciplinas: <br>";
// echo $disciplinas=disclan2($clan);
echo $disciplinas=disclan($clan);   

echo "<br>";
echo "<br>";
?>

<a href="./formulario_ini">Volver</a>