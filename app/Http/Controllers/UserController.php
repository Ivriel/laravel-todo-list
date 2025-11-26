<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function login():Response
    {
        return response()->view("user.login",[ // masuk ke folder user lalu ke file login
            "title"=> "Login"
        ]);
    }

    public function doLogin(Request $request ):Response|RedirectResponse
    {
        $user = $request->input("user");
        $password = $request->input("password");

        // validasi input koosng
        if(empty($user) || empty($password)) {
            return response()->view("user.login",[ // ngirim parameter buat ditampilkan di view
                "title" => "Login",
                "error"=>"User or password is required"
            ]);
        }

        // setelah login sukses
        if($this->userService->login($user,$password)) {
            $request->session()->put("user",$user);
            return redirect("/");
        }

        // kalau login gagal
        return response()->view("user.login",[
            "title"=> "Login",
            "error"=> "User or password is wrong"
        ]);
    }

    public function doLogout(Request $request):RedirectResponse
    {
        $request->session()->forget("user");
        return redirect("/");
    }

}
