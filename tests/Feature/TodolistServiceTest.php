<?php

namespace Tests\Feature;

use App\Services\TodoListService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class TodolistServiceTest extends TestCase
{
    private TodoListService $todoListService;
    protected function setUp(): void
    {
        parent::setUp();
        $this->todoListService = app(TodoListService::class);
    }

    public function testTodolistNotNull()
    {
        self::assertNotNull($this->todoListService);
    }

    public function testSaveTodo()
    {
        $this->todoListService->saveTodo("1","Ivriel");
       $todolist = Session::get("todolist"); // ini array bentuknya
       foreach ($todolist as $value) {
        self::assertEquals("1",$value['id']);
        self::assertEquals('Ivriel',$value['todo']);
       }
    }

    public function testGetTodolistEmpty()
    {
        self::assertEquals([],$this->todoListService->getTodoList());
    }

    public function testGetTodolistNotEmpty()
    {
     $expected = [
        [
            "id"=>"1",
            "todo"=>"Ivriel"
        ],
        [
            "id"=> "2",
            "todo"=> "Gunawan"
        ]
        ];
        
        $this->todoListService->saveTodo("1","Ivriel");
        $this->todoListService->saveTodo("2","Gunawan");

        self::assertEquals($expected,$this->todoListService->getTodoList());
    }

    public function testRemoveTodo()
    {
        $this->todoListService->saveTodo("1","Ivriel");
        $this->todoListService->saveTodo("2","Gunawan");

        self::assertEquals(2,sizeof($this->todoListService->getTodoList()));
        $this->todoListService->removeTodo("3");    
        self::assertEquals(2,sizeof($this->todoListService->getTodoList()));
        $this->todoListService->removeTodo("1");
        self::assertEquals(1,sizeof($this->todoListService->getTodoList()));
        $this->todoListService->removeTodo("2");
        self::assertEquals(0,sizeof($this->todoListService->getTodoList()));
    }

}
