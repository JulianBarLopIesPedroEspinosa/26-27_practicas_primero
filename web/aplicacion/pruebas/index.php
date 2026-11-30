<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//Controlador
$barra = [

    [
        "TEXTO" => "inicio",
        "ENLACE" => "/index.php",
        "ADICIONAL" => ">>"
    ],
    [
        "TEXTO" => "Pruebas",
        "ENLACE" => "index.php"
    ]
];

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() {}

//vista
function cuerpo()
{
?>
    <br><br>
    <main id="main">
        <br><br>
        <a href="basicas.php">Funcionamiento basico</a> <br>
        <a href="indexFunciones.php">Funciones</a> <br>  
        <a href="pagformulario.php">Formulario Peticiones Respuesta</a>      
        <a href="pruebaBD.php">Prueba BBDD</a>  

    </main>
<?php
}
