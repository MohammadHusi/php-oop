<?php

class SocialMedia{
    public string $nama;
}
final class Facebook extends SocialMedia
{
    final public function login(string $username,string $password): void
    {

    }
}

class FakeFacebook extends Facebook // error
{
    public function login(string $username,string $password): void// error
    {

    }
}