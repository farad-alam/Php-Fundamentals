<?php

class Car {
    public string $brand;
    public string $model;
    public string $year;

    function __construct($brand, $model, $year){
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    function getCarInfo(){
        echo "{$this->brand} {$this->model} ({$this->year})";
    }
}

$toyota = new Car("Toyota","preius","2020");

$toyota->getCarInfo()









?>