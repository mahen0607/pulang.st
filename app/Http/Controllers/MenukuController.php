<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenukuController extends Controller
{
    public function index()
    {
        return view('menuku');
    }
}