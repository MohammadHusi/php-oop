<?php

class  Person {

    var $name;
    var $address;
    var $country;
}
$person = new Person();
$person->name ="Husi";
$person->address = "Paleangaan";
$person->country ="Indonesia";


var_dump($person);
echo "Nama : $person->name".PHP_EOL;
echo "Alamat : $person->address".PHP_EOL;
echo "Negara : $person->country".PHP_EOL;