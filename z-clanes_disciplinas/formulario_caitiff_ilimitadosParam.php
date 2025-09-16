<?php
$clan=$_GET["clan"];
echo "Clan: ".$clan;
require_once("./funciones.php");

/*
Este archivo permite parametros ilimitados.
Sin enviar el array completo con serialize(arr).
*/

if(isset($_POST["enviar"])){
    if(!empty($_POST["disciplinas"])){
        $disciplinas=$_POST["disciplinas"];
        $parametros="?clan=".$clan;
        foreach($disciplinas as $key => $valor){
            // echo $valor.": ".$valor."<br>";
            $parametros.='&p'.$key.'='.$valor;
        }

        if(count($disciplinas)<3){
            echo "Solo puedes seleccionar 3";
        }else{
            header("location: ./salida_caitiff.php.$parametros");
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