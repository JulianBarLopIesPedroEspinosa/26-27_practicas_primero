<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//Controlador//{

$barra = [

    [
        "TEXTO" => "inicio",
        "ENLACE" => "/../../index.php",
        "ADICIONAL" => ">>"
    ],
    [
        "TEXTO" => "Pruebas"
    ],
    [
        "TEXTO" => "basicas"
    ]
];
//datos basicos
$nombre = "Julian";
$edad = 30;

$basicos = [
    "nombre" => $nombre,
    "edad" => $edad
];


$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = "localhost:3307";
$bd = getenv("MYSQL_DATABASE");

//relleno otras
$otras = rellenarOtras();

// }

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("Paso Parametros", $barra);
cuerpo($basicos, $otras);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{
?>
    <!-- esto va en el head -->
<?php

}

//vista
function cuerpo($bas, $ot)
{
?>
    <br><br>
<?php


}

function rellenarOtras()
{
    return " 2 de DAW";
}
