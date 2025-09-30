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

$toyota->getCarInfo();


class User{
    public string $name;
    public string $email;

    function __construct($name, $email)
    {
        $this->name = $name;
        $this->email = $email;
    }

    function getUserInfo(){
        echo "Name: {$this->name}, Email: {$this->email}";
    }

}


class Admin extends User {
    public string $role;

    function __construct($name, $email, $role="Admin")
    {
        parent::__construct($name, $email);
        $this->role = $role;
    }

    function getAdminInfo(){
        echo "{$this->getUserInfo()} and {$this->role}";
    }
}

$personAdmin = new Admin("Farad", "email@gmail.com","Admin");

$personAdmin->getAdminInfo()






?>