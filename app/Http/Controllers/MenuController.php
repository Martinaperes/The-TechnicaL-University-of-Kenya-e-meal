<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display the menu for users.
     */
    public function index()
    {
        $categories = Category::with(['menuItems' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        return view('menu.index', compact('categories'));
    }
}