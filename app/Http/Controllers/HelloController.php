<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    //
    public function index(): Response{
        return response(content: "Bonjour depuis le controller", status: 200);
    }
}
