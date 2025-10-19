<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "Husi";
$manager->sayHello("Fauzi");

$vp = new VicePresident();
$vp->name = "Mohammad";
$vp->sayHello("Mohammad Husi");