<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Field;

class HomeController extends Controller
{
    public function index()
    {
        $fields = Field::where('status', 'active')->get();

        return view('frontend.home', compact('fields'));
    }
}
