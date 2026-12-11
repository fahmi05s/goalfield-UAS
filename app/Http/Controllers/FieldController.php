<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Field;

class FieldController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;    
    $fields = Field::where('status', 'active')
            ->where('name', 'like', '%' . $search . '%')
            ->paginate(3)
            ->withQueryString();

        return view('frontend.fields.index', compact('fields'));
    }

    public function show($id)
    {
        $field = Field::where('status','active')
            ->findOrFail($id);

        return view('frontend.fields.show', compact('field'));
    }
}
