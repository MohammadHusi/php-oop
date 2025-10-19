<?php

require_once "data/Programmer.php";

$company = new Company();
$company->programmer = new Programmer("Husi");
var_dump($company);

$company->programmer = new BackendProgrammer("Husi");
var_dump($company);

$company->programmer = new FrontendProgrammer("Husi");
var_dump($company);

sayHelloProgrammer(new Programmer ("Fauzi"));
sayHelloProgrammer(new BackendProgrammer ("Fauzi"));
sayHelloProgrammer(new FrontendProgrammer ("Fauzi"));

