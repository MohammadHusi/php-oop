<?php

require_once "data/Category.php";

$category = new Category();
$category->setName("Handphone");
$category->setExpensive(true);

// $category->name = "";

$category->setName("Handphone");
echo "Name :{$category->getName()}".PHP_EOL;
echo "Exprensive : {$category->isExpensive()}" .PHP_EOL;
