<?php

namespace App\Http\Controllers;

use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user() ?? User::first();

        return view('profil.index', compact('user'));
    }
}
