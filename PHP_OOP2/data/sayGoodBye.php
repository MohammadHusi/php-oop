<?php

namespace Data\Traits;

trait sayGoodBye
{
    function goodBye(?string $name): void
    {
        if (is_null($name)){
            echo "Good bye".PHP_EOL;
        }else {
            echo "Good bye $name".PHP_EOL;
        }
    }
}

trait sayHello
{
    function hello(?string $name): void
    {
        if (is_null($name)){
            echo "sayHello".PHP_EOL;
        }else {
            echo "sayHello $name".PHP_EOL;
        }
    }
}

trait HasName
{
    public string $name;
}

trait CanRun 
{
    public abstract function run():void;
}
//#######################################################

class parentPerson{

        public function goodBye(?string $name):void
    {
        echo "Good Bye In Person ".PHP_EOL;
    }
    public function hello(?string $name):void
    {
        echo "Hello In Person ".PHP_EOL;
    }
}

trait All {
    use sayGoodBye, sayHello, HasName,CanRun{
        
    }
}


//##########################################################
class Person extends ParentPerson
{
    // use sayGoodBye, SayHello ,HasName ,CanRun{

    //     //bisa di override
    //     //hello as privete;
    //     //goodBye as private;
    // } 


    use All;

    public function run():void
    {
        echo "Person $this->name is running".PHP_EOL;
    }


}

