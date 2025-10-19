<?php

interface HelloWorld
{
    function sayHello(): void;
}

$helloWorld = new class ("Husi")implements HelloWorld{

    public string $nama;

    public function __construct(string $name){
        $this->name = $name;
    }

    public function sayHello(): void
    {
        echo "Hello $this->name".PHP_EOL;
    }
};

$helloWorld->sayHello();