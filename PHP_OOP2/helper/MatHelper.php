<?php

namespace Helper;

// class MatHelper
// {
//     static public string $name = "MatHelper";
// }

class MatHelper
{
    static public string $name = "MatHelper";

    static public function sum (int...$numbers):int
    {
        $total = 0;
        foreach ($numbers as $numbers){
            $total += $numbers;
        }
        return $total;
    }
}
