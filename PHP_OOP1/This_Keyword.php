<?php

class  Person {

    var string $name;
    var string $address;
    var string $country;

    function sayHello(?string $name)
    {
        if (is_null($name)){
            echo "Hi My Name Is $this->name".PHP_EOL;
        }else{
            echo "Hello $name, My Name Is $this->name".PHP_EOL;
        }
    }
}

$husi = new Person ();
$husi->name = " Husi";
$husi->sayHello("Husi");

$fauzi = new Person ();
$fauzi->name = " Fauzi";
$fauzi->sayHello(null);



// $person = new Person();
// $person->name ="Husi";
// $person->sayHello("Fauzi");
