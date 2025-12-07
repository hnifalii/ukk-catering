<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $show = [1, 3, 4, 5];
        $categories = Category::whereIn('id', $show)->get();

        return view('client.index', compact('categories'));
    }
}
