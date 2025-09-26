<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch 3 random popular meals
        $popularMeals = MenuItem::inRandomOrder()->limit(3)->get();

        return view('home', compact('popularMeals'));
    }
}
