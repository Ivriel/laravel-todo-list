<?php

namespace App\Services\Impl;

use App\Services\UserService;

class UserServiceImpl implements UserService
{
    private array $users = [
        "ivriel"=>"rahasia"
    ]; // buat memori pengganti database

    function login(string $user, string $password):bool
    {
        if(!isset($this->users[$user])) { // apakah ada user yang sama dengan user yang dikirim
          return false;
        }
        $correctPassword = $this->users[$user];
       return $password == $correctPassword;
    }

}