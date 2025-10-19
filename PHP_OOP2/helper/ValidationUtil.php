<?php

class ValidationUtil
{
    static function validate(LoginRequest $requeest)
    {
        if (!isset($requeest->username)){
            throw new ValidationException("username is null");
        }else if (!isset($requeest->password)){
            throw new ValidationException("password is null");
        }
    }

    static function validateReflection($requeest)
    {
        $reflection = new ReflectionClass($requeest);
        $properties = $reflection->getProperties(ReflectionProperty::IS_PUBLIC);
        foreach ($properties as $property){
            if (!$property->isInitialized($requeest)){
                throw new ValidationException("$property->name is not set");
            }else if (is_null($property->getValue($requeest))){
                throw new ValidationException("$property->name is null");
            }
        }
    }


}