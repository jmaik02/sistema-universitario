<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $usuarios = User::all(); // trae todos los usuarios

        return view('admin.index', compact('usuarios'));
    }
}