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
    $listaDis=clanesyDisciplinas();
    $listaClan=listaClan();


    if(isset($_POST["enviar"])){
      if(!empty($_POST["datos"]["disciplina"])){
          // header("location: ./salida_disciplina.php?disciplina=$disciplina");
          $disciplina=$_POST["datos"]["disciplina"];
          echo "La disciplina <b>".$disciplina."</b>";
          $arrclanes=clanesEndisciplinas($disciplina);
          if(count($arrclanes)<2){
            echo "<br>la posee el clan:<br>";
            }else{
            echo "<br>la poseen los clanes:<br>";
          }
          foreach($arrclanes as $valor){
            echo "-".$valor;
          }
          
        }
    }else{
      echo "Esperando datos";
    }
    echo "<br>";
    if(isset($_POST["enviar"])){
      if(!empty($_POST["datos"]["clan"])){
          $clan=$_POST["datos"]["clan"];
          echo "Las disciplinas del clan <b>".$clan."</b> son:<br>";
          $textodisci=disclan($clan);
          echo $textodisci;
        }
    }else{
      echo "Esperando datos";
    }
?>
    <h1>Elige una disciplina</h1>
    <p>y consulta que clanes la poseen.</p>
    <p>colocar el bootstrap</p>
    <form action="" method="POST" name="datos">
        <select name="datos[disciplina]" class="form-select" aria-label="Default select example">
            <option selected>Elige una disciplina</option>
            <?php
          foreach($listaDis as $key => $valor){
            echo '<option value='.$key.'>'.$key.'</option>';
          }
?>
        </select>
        <select name="datos[clan]">
            <option selected>Elige un clan</option>
            <?php
          foreach($listaClan as $key => $valor){
            echo '<option value='.$valor.'>'.$valor.'</option>';
          }
?>
        </select>
        <input type="submit" value="enviar" name="enviar">
    </form>
</body>

</html>