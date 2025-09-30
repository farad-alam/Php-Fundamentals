<?php
session_start();
function breakLine(){
    echo "<br>";
}

$name = "Farad";
$email = "farad@gmail.com";
$age = 30;

echo "Hello, I am $name, i am $age now, and my email is $email <br>";



// 2
$number = 10;

if ($number > 0) {
    echo "Its a possitive number <br>";
    if ($number % 2 === 0) {
        echo "its a Even Number";
    } else {
        echo "its a Odd Number";
    }
} elseif ($number < 0) {
    echo "its a negetive number";
} else {
    echo " its a big Zero";
}
breakLine();

// 3
echo "SOLUTION 3: <br>";
$print_count = 1;
// while($print_count <= 100){
//     echo $print_count . "<br>";
//     $print_count++;
// }

for($i=1; $i<=100; $i++){
    if ($i%5 === 0) {
        echo $i . breakLine();
    }
    
}

$numbers = range(1,100);
// print_r($numbers);
// foreach($numbers as $num){
//     if ($num % 5 === 0) {
//         echo $num . breakLine();
//     }
// }

breakLine();
echo "Solution 4:";

$assArray =  [
 "farad" => "Farad@gmail.com",
 "jilani" => "jislai.com",
 "ahmod" => "ahmod.com", 

];

print_r(array_keys($assArray));

echo $assArray["farad"];


breakLine();
echo "Solution 5:";
breakLine();

function calculateDiscount($price, $discountPercent){
    
    return is_numeric($price) ? ($price*$discountPercent) / 100 : "Please provide a number";
}

echo calculateDiscount("10gjh", 10);

breakLine();
echo "Solution 6:";
breakLine();

$fullName = "Farad Alam Foisal";

echo strtoupper($fullName);
breakLine();
$nameArray = explode(" ", $fullName);

echo $nameArray[0];
breakLine();
echo strlen($fullName);

breakLine();
echo "Solution 6:";
breakLine();

// array_map(function($nm){echo $nm * $nm . breakLine(); }, $numbers);

breakLine();
echo "Solution 6:";
breakLine();

$names = ["Farad", "Ayesha", "Rafi", "Sami"];

$file = fopen("users.txt", "w");

if ($file) {
    foreach($names as $name){
        fwrite($file, $name.PHP_EOL);
        
    }
    fclose($file);
    echo " All names are written";
} else {
    echo "File can not be opend!";
}

breakLine();
echo "Solution 9:";
breakLine();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fName = $_POST["name"] ?? "";
    $fEmail = $_POST["email"] ?? "";
    $fPass = $_POST["pass"] ?? "";

    if (!empty($fName)) {
        $_SESSION["name"] = $fName;
    }
}

if (isset($fName)) {
    $_SESSION["name"] = $fName;
}


if (isset($_SESSION["name"])) {
    
    echo "Welcome ". $_SESSION["name"];
}







?>