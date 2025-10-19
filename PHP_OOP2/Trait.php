<?php

require_once "data/sayGoodBye.php";

use Data\Traits\{Person, SayHello, SayGoodBye};

$person = new Person();
$person->goodBye("Husi");
$person->hello("Fauzi");

$person->name = "Mohammd";
var_dump($person);

$person->run();