<?php

Class ControladorPlantilla{
    /**
     * Llamada a la plantilla
     */
    public function ctrTraerPlantilla(){
        #include se usa para traer un archivo externo
        include "vistas/plantilla.php";

    }

}