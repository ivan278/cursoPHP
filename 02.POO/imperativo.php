<?php

#Código imperativo o espagheti

$automovil1 = (object)["marca"=>"Toyota","modelo"=>"Corolla","año"=>2020];
$automovil2 = (object)["marca"=>"Honda","modelo"=>"Civic","año"=>2019];

function mostrar($automovil){
    echo"<p>Hola! soy un {$automovil->marca} {$automovil->modelo} del año {$automovil->año}</p>";
}

mostrar($automovil1);
mostrar($automovil2);
