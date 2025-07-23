<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function search()
{
    return view('findpage');
}

public function searchResults(Request $request)
{
    $query = \App\Models\Test::query();

    if ($request->product_id) {
        $query->where('product_id', $request->product_id);
    }

    if ($request->testing_id) {
        $query->where('testing_id', $request->testing_id);
    }

    if ($request->type_of_testing) {
        $query->where('type_of_testing', $request->type_of_testing);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $results = $query->get();

    return view('findpage', compact('results'));
}

}
