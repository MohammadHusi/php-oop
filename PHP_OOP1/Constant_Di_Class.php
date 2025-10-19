<?php

class  Person {
    const AUTHOR = "Santri Teknologi";
    var string $name;
    var ?string $address=null;
    var string $country ="Indonesia";
}
define ("APPLICATION","Belajar php oop");
const APP_VERSION = "1.0.0";

echo APPLICATION .PHP_EOL;
echo APP_VERSION .PHP_EOL;
echo Person::AUTHOR.PHP_EOL;