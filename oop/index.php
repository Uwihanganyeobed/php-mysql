<?php
// oop
class Car{
    // access modifiers
    // public, private, protected

    public $color;
    private $engine;
    protected $model= "BMW";

    function setEngine($engine){
        $this->engine= $engine;
    }
    function getEngine(){
        return $this->engine;
    }

    function displayCar(){
        return "Car color is " . $this->color . ", model is " . $this->model . " and engine is " . $this->engine;

    }
}

// object creation
$mycar = new Car();
$mycar->setEngine("V8");
echo $mycar->getEngine();
echo "\n";
$mycar->color= "Red";
// $mycar->model= "BMW"; cannot be accessed because it is protected
echo $mycar->displayCar();

echo "\n";

class Model extends Car{

    function displaModel(){
        return "Model is " . $this->model;
    }
}
$modelCar = new Model();
echo $modelCar->displaModel();
?>