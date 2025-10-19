<?php

class  Person {
    const AUTHOR = "Santri Teknologi";
    var string $name;
    var ?string $address=null;
    var string $country ="Indonesia";
    public function __construct(string $name,?string $address)
    {
        $this->name = $name;
        $this->address = $address;
    }
}


$person = new Person ("Husi","Fauzi");
$person->country = "Indonesia";
var_dump ($person);


define ("APPLICATION","Belajar php oop");
const APP_VERSION = "1.0.0";

echo APPLICATION .PHP_EOL;
echo APP_VERSION .PHP_EOL;
echo Person::AUTHOR.PHP_EOL;