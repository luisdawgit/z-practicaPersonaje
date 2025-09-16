<?php
$clan=$_GET["clan"];
echo "Clan: ".$clan;
require_once("./funciones.php");
/*    
Este solo permite pasar 3 parametros,
es decir, 3 disciplinas.
*/    
if(isset($_POST["enviar"])){
    if(!empty($_POST["disciplinas"])){
        $disciplinas=$_POST["disciplinas"];

        var_dump($disciplinas);

        if (isset($disciplinas[0]) && isset($disciplinas[1]) && isset($disciplinas[2])) {
            $p0='&p0='.$disciplinas[0];
            $p1='&p1='.$disciplinas[1];
            $p2='&p2='.$disciplinas[2];
        }

        if(count($disciplinas)<3){
            echo "Solo puedes seleccionar 3";
        }else{
            $parametros="?clan=".$clan.$p0.$p1.$p2;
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