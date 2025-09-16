<?php
$clan=$_GET["clan"];
$exp=$_GET["exp"];
echo "Clan: ".$clan;
echo "Puntos de experiencia: ".$exp;
require_once("./funciones.php");

/*      
Este archivo SI permite parametros ilimitados.
Usando serialize(arr) para enviar el array completo.

Ademas el numero de parametros dependera de la variable "exp".
*/
if(isset($_POST["enviar"])){
    if(!empty($_POST["disciplinas"])){
        $disciplinas=$_POST["disciplinas"];
        $parametros=[];//"?clan=".$clan;
        foreach($disciplinas as $key => $valor){
            $parametros[$key]=$valor;
        }
        $parametros2=serialize($parametros);

        if(count($parametros)>$exp){
            echo "Solo puedes seleccionar ".$exp;
        }else{
            header("location: ./salida_caitiff.php.?clan=".$clan."&exp=".$exp."&parametros2=".$parametros2);
        }
    }
}else{
    echo "escoge disciplinas";
}
?>

<form action="" method="POST" name="disciplinas">
    <br>
    <label>Elige 3 disciplinas</label>
    <br>
    <?php 
    $listadisciplinas=[];
        $listadisciplinas=disciplinas();
        foreach($listadisciplinas as $key => $valor){
            echo '<input type="checkbox" name=disciplinas[] value='.$valor.'>'.$valor.'<br>';
        }
    ?>

    <input type="submit" value="enviar" name="enviar">
</form>
<br>
<a href="./formulario_ini">Volver</a>