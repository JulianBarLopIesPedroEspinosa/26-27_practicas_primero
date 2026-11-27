<?php
include_once(dirname(__FILE__) . "/cabecera.php");
// ------------------------------------------------------------------
// CONTROLADOR
// ------------------------------------------------------------------

$barra = [

    [
        "TEXTO" => "inicio",
        "ENLACE" => "index.php"
    ]
];

// ------------------------------------------------------------------
// VISTA
// ------------------------------------------------------------------
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************


function cabecera()
{

?>
    <!-- esto va en el head -->
<?php

}

//vista
function cuerpo()
{
?>
    <main id="main">
        <br><br>
        <a href="./aplicacion/Proyecto1/index.php">Proyecto1 </a> <br>
        <a href="./aplicacion/Proyecto2/index.php">Proyecto2 </a> <br>
        <a href="./aplicacion/Proyecto3/index.php">Proyecto3 </a> <br>
        <a href="./aplicacion/Proyecto4/index.php">Proyecto4 </a> <br>
        <a href="./aplicacion/Proyecto5/index.php">Proyecto5 </a> <br>
        <a href="./aplicacion/Proyecto7/index.php">Proyecto7 </a> <br>


        <a href="./aplicacion/pruebas/index.php">Pruebas</a>
    </main>
<?php
}
