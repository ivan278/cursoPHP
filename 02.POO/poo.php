<?php

#Clases
#Una clase es un molde para crear objetos con propiedades y métodos específicos. 
class Automovil{
    //Propiedades
    //Son las características del objeto
    public $marca;
    public $modelo;
    public $año;

    //Métodos
    //Son las acciones que puede realizar el objeto. La diferencia con las funciones es que los métodos están dentro de una clase.
    public function mostrar(){
        echo"<p>Hola! soy un {$this->marca} {$this->modelo} del año {$this->año}</p>";
    }
}

//Objetos
//Son instancias de una clase. Un objeto es una entidad que tiene propiedades y métodos definidos por su clase.
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->año = 2020;
$a->mostrar() ;

$b = new Automovil();
$b->marca = "Honda";
$b->modelo = "Civic";
$b->año = 2019;
$b->mostrar();

$c = new Automovil();
$c->marca = "Ford";
$c->modelo = "Focus";
$c->año = 2018;
$c->mostrar();

$d = new Automovil();
$d->marca = "Chevrolet";
$d->modelo = "Malibu";
$d->año = 2020;
$d->mostrar();