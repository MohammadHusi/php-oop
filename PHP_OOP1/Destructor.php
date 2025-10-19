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
        echo "Author :" .self :: AUTHOR .PHP_EOL;
    }

    function __destruct()
    {
        echo "Object person $this->name is destroyed" .PHP_EOL;
    }

}


$husi = new Person ("Husi","Palengaan");
$fauzi= new Person ("Fauzi","Palengaan");
echo"Program Selesai".PHP_EOL;
 
