<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Affiche la page dashboard admin
    public function index()
    {
        return view('admin.dashboard');
    }
}
