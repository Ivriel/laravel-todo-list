<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TodolistControllerTest extends TestCase
{
    public function testTodolist()
    {
       $this->withSession([
        "user"=>"ivriel",
        "todolist"=> [
            [
            "id"=>"1",
            "todo"=>"Ivriel"
            ],
            [
                "id"=> "2",
                "todo"=> "gunawan"
            ]
        ]
       ])->get("/todolist")->assertSeeText("1")->assertSeeText("Ivriel")->assertSeeText("2")->assertSeeText("gunawan");
    }

    public function testAddTodoFailed()
    {
        $this->withSession([
            "user"=>"ivriel"
        ])->post("/todolist",[])->assertSeeText("Todo is required");
    }

    public function testAddTodoSuccess()
    {
        $this->withSession([
            "user"=>"ivriel"
        ])->post("/todolist",[
            "todo"=>"Ivriel"
        ])->assertRedirect("/todolist");
    }

    public function testRemoveTodolist()
    {
         $this->withSession([
        "user"=>"ivriel",
        "todolist"=> [
            [
            "id"=>"1",
            "todo"=>"Ivriel"
            ],
            [
                "id"=> "2",
                "todo"=> "gunawan"
            ]
        ]
       ])->post("/todolist/1/delete")->assertRedirect("/todolist");
    
    }

}
