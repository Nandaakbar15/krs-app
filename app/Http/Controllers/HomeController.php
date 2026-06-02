<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function home()
    {
        $username = Auth::user()->name;
        return view("dashboard.layouts.home", [
            'username' => $username
        ]);
    }
}
