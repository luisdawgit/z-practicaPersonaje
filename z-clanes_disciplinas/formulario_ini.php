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
    $lista=listaClan();
    
    if(isset($_POST["enviar"])){
      if(empty($_POST["datos"]["exp"]) || empty($_POST["datos"]["clan"])){
        header("location: ./formulario_ini.php?clan=$clan");
      }else{
        $exp= $_POST["datos"]["exp"];
        $clan= $_POST["datos"]["clan"];
        if($clan != "caitiff"){
          header("location: ./salida_base.php?clan=$clan&exp=$exp");
        }else if($clan="caitiff"){
          header("location: ./formulario_caitiff.php?clan=$clan&exp=$exp");
        }
      }
    }else{
      echo "Esperando datos";
    }
?>
    <h1>Tienes 10 puntos para elegir</h1>
    <p>colocar el bootstrap</p>
    <form action="" method="POST" name="datos">
        <select name="datos[clan]" class="form-select" aria-label="Default select example">
            <option selected>Elige un clan</option>
            <?php
          foreach($lista as $key => $valor){
            echo '<option value='.$valor.'>'.$valor.'</option>';
          }
      
?>
        </select>
        <input type="number" name="datos[exp]">
        <input type="submit" value="enviar" name="enviar">
    </form>
</body>

</html>