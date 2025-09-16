<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>

<body>
    <?php
    require_once("./funciones.php");

    echo "Funciona<br>";
// $arr[]=disciplinasDeClan("");
$respuesta1=disclan("ventrue");

echo  "Ventrue: ";
echo "<br>";
echo  $respuesta1;
echo "<br>...<br>";
$respuesta2=clanesEndisciplinas("presencia");
echo "<br>";
echo  "Presencia: ";
echo "<br>";
echo  $respuesta2;
?>

</body>

</html>