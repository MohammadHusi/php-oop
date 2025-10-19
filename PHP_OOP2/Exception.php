<?php

require_once "exception/ValidationException.php";
require_once "data/LoginRequest.php";
require_once "helper/Validation.php";

$loginRequest = new LoginRequest();
$loginRequest->username =" ";
$loginRequest->password =" ";
// validateloginRequest($loginRequest);
#################################################################

// try {
//     validateLoginRequest($loginRequest);
// }catch (ValidationException $exception) {
//     echo "Validation Error : {$exception->getMessage()}".PHP_EOL;
// }catch (Exception $exception) {
//     echo "Error : {$exception->getMessage()}".PHP_EOL;

// }

try {
    validateLoginRequest($loginRequest);
    echo "VALID" .PHP_EOL;
}catch (ValidationException | Exception $exception) {
    echo "Error : {$exception->getMessage()}".PHP_EOL;
#####################

    var_dump($exception->getTrace());

## ATAU DENGAN INI

echo $exception->getTraceAsString().PHP_EOL;

####################
}finally {
    echo "ERROR ATU ENGGAK, AKAN DIEKSEKUSI".PHP_EOL;
}




