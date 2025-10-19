<?php

class  Person {

    const AUTHOR = "Santri Teknologi !";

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

    function info()

    {
        echo "AUTHOR : " . self :: AUTHOR .PHP_EOL;
    }

}
$person = new Person();
$person->name ="Husi";
$person->sayHello("Fauzi");
$person->info();
$person->info();