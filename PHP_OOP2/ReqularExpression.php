<?php

$matches = [];
$result = (bool)preg_match_all("/usi|awan|edy/i", "Usi Fauzi Husi",$matches);
var_dump($result);
var_dump($matches);
###############################################

$result = preg_replace("/anjing|bangsat/i", "***", "dasar lu anjing dan bangsat!");

var_dump($result);
################################################
$result = preg_split("/[\s,-]/", "Fauzi Mohammad Husi Santri,Teknologi-Now");
var_dump($result);