<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
   public function testLoginPage()
   {
    $this->get('/login')->assertSeeText("Login");
   }

   public function testLoginPageForMember()
   {
    $this->withSession([
        "user" => "ivriel"
    ])->get("/login")->assertRedirect("/");
   }

   public function testLoginSuccess()
   {
    $this->post("/login",[
        "user" => "ivriel",
        "password" => "rahasia"
    ])->assertRedirect("/")->assertSessionHas("user","ivriel");
   }
   public function testLoginForUserAlreadyLogin()
   {
    $this->withSession([
        "user"=> "ivriel"
    ])->post("/login",[
        "user" => "ivriel",
        "password" => "rahasia"
    ])->assertRedirect("/");
   }

   public function testLoginValidationError()
   {
    $this->post("/login",[])->assertSeeText("User or password is required");
   }
    
   public function testLoginFailed()
   {
    $this->post("/login",[
        "user"=> "wrong",
        "password"=>"wrong"
    ])->assertSeeText("User or password is wrong");
   }

   public function testLogoout()
   {
    $this->withSession([
        "user"=>"ivriel"
    ])->post("/logout")->assertRedirect("/")->assertSessionMissing("user");
   }

   public function testLogoutGuest()
   {
    $this->post("/logout")->assertRedirect("/");
   }

}
