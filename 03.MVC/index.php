<?php

#El index es el punto de entrada a la aplicación
#Aquí se cargan las librerías necesarias y se inicia la aplicación

#requirest_once se usa para traer un archivo externo una sola vez
require_once "controladores/plantilla.controlador.php";

$plantilla = new ControladorPlantilla();
$plantilla -> ctrTraerPlantilla();
