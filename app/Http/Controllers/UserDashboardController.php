<?php

namespace App\Http\Controllers;

class UserDashboardController
{
    public function index()
    {
        return view('landing');
    }
}