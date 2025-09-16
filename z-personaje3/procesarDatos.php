<?php
// $_POST[""];
require_once("./clase_HojaPersonaje.php");

$nombre=$_POST["nombre"];
$edad=$_POST["edad"];
$clan=$_POST["clan"];
$disciplinas=$_POST["disciplinas"];


$cosa=new HojaPersonaje($nombre, $edad, $clan, $disciplinas);
echo $cosa->mostrar();
echo "----------------";
echo "<br>";
echo "<br>";
echo "<br>";

// phpinfo();//
?>