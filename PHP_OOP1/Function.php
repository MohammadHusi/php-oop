<?php

class  Person {

    var string $name;
    var string $address;
    var string $country;

    function sayHello(string $name)
    {
        echo "Hello $name" .PHP_EOL;
    }
}
$person = new Person();
$person->name ="Husi";
$person->address = "Paleangaan";
$person->country ="Indonesia";

$person->sayHello("Fauzi");


var_dump($person);
echo "Nama : $person->name".PHP_EOL;
echo "Alamat : $person->address".PHP_EOL;
echo "Negara : $person->country".PHP_EOL;