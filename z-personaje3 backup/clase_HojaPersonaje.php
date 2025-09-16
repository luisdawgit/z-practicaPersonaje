<?php

class HojaPersonaje{
   protected $nombre;
   protected $edad;
   protected $clan;
   protected $disciplinas;

    function __construct($nombre, $edad, $clan, $disciplinas){
        $this->nombre=$nombre;
        $this->edad=$edad;
        $this->clan=$clan;
        $this->disciplinas=$disciplinas;
        // $this->d1=$d1;
    }
    
    function mostrar(){
        $texto="Nombre: ".$this->nombre."<br>".
        "Edad: ".$this->edad."<br>".
        "Clan: ".$this->clan."<br>";
        "Disciplinas<br>";
        foreach($this->disciplinas as $key => $valor){
            $texto.= $key.": Nivel ".$valor."<br>";
        }
        return $texto;
    }
}