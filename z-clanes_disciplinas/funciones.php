<?php

function listaClan (){
    $listaOpciones=["ventrue", "brujah", "toreador", "malkavian", "nosferatu","caitiff"];
    return $listaOpciones;
}

function disclan($clanx){
    $text="x";
    
switch($clanx){
    case "ventrue":
        $text= "presencia, dominacion, fortaleza";
        break;

    case "toreador":
        $text= "presencia, auxpex, celeridad";
        break;

    case "brujah":
        $text= "presencia, potencia, celeridad";
        break;
            
    case "nosferatu":
        $text= "ofuscacion, animalismo, potencia";
        break;

    case "malkavian":
        $text= "ofuscacion, auxpex, dementacion";
        break;

    // default:
    //     $text= "No se eligio clan";
    //     break;
}
    return $text;
}
function disciplinas(){
    $disciplinas=["potencia","celeridad","fortaleza","auxpex","presencia","dominacion","protean","ofuscacion","animalismo","obtenebracion","quimerismo","dementacion"];
    return $disciplinas;
}
function clanesEndisciplinas($ladisciplina){
    //Le das una disciplina y te devuelve los clanes
    $disciplinasConClanArr=[
        "potencia"=>["brujah","nosferatu","lasombra"],
        "celeridad"=>["brujah","toreador"],
        "fortaleza"=>["ventrue","gangrel"],
        "auxpex"=>["toreador","malkavian"],
        "presencia"=>["brujah","toreador","ventrue"],
        "dominacion"=>["ventrue","malkavian","lasombra"],
        "protean"=>["gangrel"],
        "ofuscacion"=>["nosferatu","malkavian"],
        "animalismo"=>["nosferatu","gangrel"],
        "obtenebracion"=>["lasombra"],
        "quimerismo"=>["ravnos"],
        "dementacion"=>["malkavian"]
        ];
        
        $texto="";
        foreach($disciplinasConClanArr as $key =>$valor){
            if($ladisciplina==$key){
                foreach($valor as $key2 =>$valor2){
                    $texto.="-".$valor2."<br>";
                }
            }
        }
        return $texto;
}
function disciplinasDeClan ($clan){
    //Le das una clan y te devuelve las disciplinas
    $disciplinasConClanArr=[
        "potencia"=>["brujah","nosferatu"],
        "celeridad"=>["brujah","toreador"],
        "fortaleza"=>["ventrue","gangrel"],
        "auxpex"=>["toreador","malkavian"],
        "presencia"=>["brujah","toreador"],
        "dominacion"=>["ventrue","malkavian"],
        "protean"=>["gangrel"],
        "ofuscacion"=>["nosferatu","malkavian"],
        "animalismo"=>["nosferatu","gangrel"],
        "obtenebracion"=>["lasombra"],
        "quimerismo"=>["ravnos"],
        "dementacion"=>["malkavian"]
        ];
    foreach($disciplinasConClanArr as $key =>$valor){
        $arr=[];
        if($clan==$valor){
            $arr[]=$key;
        }
        return $arr;
    }
}