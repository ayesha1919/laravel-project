<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestingType;

class TestingTypeController extends Controller
{
    public function index()
    {
        $testingTypes = TestingType::all();
        return view('testingtype', compact('testingTypes'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
        ]);

        TestingType::create([
            'type_name' => $request->type_name,
            'description' => $request->description,
        ]);

        return redirect()->route('testing-types.create')->with('success', 'New Testing Type added successfully.');
    }

    public function edit($id)
    {
        $type = TestingType::findOrFail($id);
        return view('edittype', compact('type'));
    }
    public function destroy($id)
{
    $type = TestingType::findOrFail($id);
    $type->delete();

    return redirect()->route('testing-types.index')->with('success', 'Testing Type deleted successfully.');
}


    public function update(Request $request, $id)
    {
        $request->validate([
            'type_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $type = TestingType::findOrFail($id);
        $type->update([
            'type_name' => $request->type_name,
            'description' => $request->description,
        ]);

        return redirect()->route('testing-types.index')->with('success', 'Testing Type updated successfully.');
    }
}
