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

$personAdmin->getAdminInfo();



// Solution 3:
// 🔹 Problem 3: Abstract Class & Polymorphism

// Task:
// Create an abstract class PaymentGateway with:

// Abstract method: processPayment($amount)

// Then create 2 child classes:

// PayPalGateway → prints "Processing $amount via PayPal"

// StripeGateway → prints "Processing $amount via Stripe"

// Write code that takes a PaymentGateway object and calls processPayment().

// 👉 Concepts practiced: abstract class, abstract method, polymorphism.


abstract class PaymentGateway{

    abstract function processPayment($amount);
}

class PayPalGateway extends PaymentGateway{
    function processPayment($amount){
        echo "Processing {$amount} via PayPal";
    }

}

class StripeGateway extends PaymentGateway{
    function processPayment($amount){
        echo "Processing {$amount} via Stripe";
    }

}


function makePayment(PaymentGateway $getway, $amount){
    return $getway->processPayment($amount);
}


$payPal = new PayPalGateway();
$stripe = new StripeGateway();

makePayment($payPal, 50);
makePayment($stripe, 50);


?>