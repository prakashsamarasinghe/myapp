<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home', ['name' => 'Prakash']);
    }

    public function test() {
        return "This is Home Page test function from Controller";
    }
}
